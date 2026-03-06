<?php

namespace App\Http\Controllers\Rapports;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use App\Models\Direction;
use App\Models\Service;
use App\Models\Agent;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RendezVousExport;

class RapportRendezVousController extends Controller
{
    public function __construct()
    {
        Carbon::setLocale('fr');
    }

    public function index_rdv()
    {
        return redirect()->route('rapports.rendez_vous.periodique');
    }

    /**
     * 1. Rapport Journalier
     */
    public function journalier(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        $query = RendezVous::with(['visiteur', 'agent.service.direction'])
            ->whereDate('date_rdv', $date);

        $rendezVous = $this->appliquerFiltres($query, $request)->get();

        $stats = $this->calculerStatistiques($rendezVous, Carbon::parse($date)->translatedFormat('l d F Y'));
        $listes = $this->getDonneesFiltres($request);

        return view('rapports.rendezvous.journalier', array_merge(
            compact('rendezVous', 'stats', 'date'),
            $listes,
            ['type' => 'rendezvous', 'date_debut' => $date, 'date_fin' => $date]
        ));
    }

    /**
     * 2. Rapport Périodique
     */
    public function periodique(Request $request)
    {
        $date_debut = $request->get('date_debut', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $date_fin = $request->get('date_fin', Carbon::now()->format('Y-m-d'));

        $query = RendezVous::with(['visiteur', 'agent.service.direction'])
            ->whereBetween('date_rdv', [$date_debut, $date_fin]);

        $rendezVous = $this->appliquerFiltres($query, $request)->get();

        $label = "Période du " . Carbon::parse($date_debut)->format('d/m/Y') . " au " . Carbon::parse($date_fin)->format('d/m/Y');
        $stats = $this->calculerStatistiques($rendezVous, $label);
        $listes = $this->getDonneesFiltres($request);

        return view('rapports.rendezvous.periodique', array_merge(
            compact('rendezVous', 'stats', 'date_debut', 'date_fin'),
            $listes,
            ['type' => 'rendezvous']
        ));
    }

    /**
     * 3. Rapport Mensuel
     */
    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));

        try {
            $dateObjet = Carbon::parse($mois . '-01');
            
            $query = RendezVous::with(['visiteur', 'agent.service.direction'])
                ->whereMonth('date_rdv', $dateObjet->month)
                ->whereYear('date_rdv', $dateObjet->year);

            $rendezVous = $this->appliquerFiltres($query, $request)->get();
            $stats = $this->calculerStatistiques($rendezVous, $dateObjet->translatedFormat('F Y'));
            $listes = $this->getDonneesFiltres($request);

            $date_debut = $dateObjet->copy()->startOfMonth()->format('Y-m-d');
            $date_fin = $dateObjet->copy()->endOfMonth()->format('Y-m-d');

        } catch (\Exception $e) {
            return back()->with('error', 'Format de mois invalide.');
        }

        return view('rapports.rendezvous.mensuel', array_merge(
            compact('rendezVous', 'stats', 'mois', 'date_debut', 'date_fin'),
            $listes,
            ['type' => 'rendezvous']
        ));
    }

    /**
     * EXPORT EXCEL
     */
    public function exportExcel(Request $request)
    {
        $query = RendezVous::with(['visiteur', 'agent.service.direction']);

        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('date_rdv', [$request->date_debut, $request->date_fin]);
            $filename = "registre_rdv_du_{$request->date_debut}_au_{$request->date_fin}.xlsx";
        } elseif ($request->filled('date')) {
            $query->whereDate('date_rdv', $request->date);
            $filename = "registre_rdv_{$request->date}.xlsx";
        } elseif ($request->filled('mois')) {
            $dateObjet = Carbon::parse($request->mois . '-01');
            $query->whereMonth('date_rdv', $dateObjet->month)->whereYear('date_rdv', $dateObjet->year);
            $filename = "registre_rdv_mensuel_{$request->mois}.xlsx";
        } else {
            $query->whereDate('date_rdv', Carbon::today());
            $filename = "registre_rdv_aujourdhui.xlsx";
        }

        $data = $this->appliquerFiltres($query, $request)->get();

        if ($data->isEmpty()) {
            return back()->with('info', 'Aucune donnée à exporter pour cette sélection.');
        }

        return Excel::download(new RendezVousExport($data), $filename);
    }

    private function appliquerFiltres($query, Request $request)
    {
        if ($request->filled('direction_id')) {
            $query->whereHas('agent.service', function($q) use ($request) {
                $q->where('direction_id', $request->direction_id);
            });
        }

        if ($request->filled('service_id')) {
            $query->whereHas('agent', function($q) use ($request) {
                $q->where('service_id', $request->service_id);
            });
        }

        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }

        return $query->orderBy('date_rdv', 'desc')->orderBy('heure_debut', 'asc');
    }

    /**
     * Récupération sécurisée des listes (Utilisation de nom_complet)
     */
    private function getDonneesFiltres(Request $request)
    {
        return [
            'directions' => Direction::orderBy('nom', 'asc')->get(), 
            
            'services'   => Service::when($request->direction_id, function($q) use ($request){
                                return $q->where('direction_id', $request->direction_id);
                            })->orderBy('nom', 'asc')->get(),

            'agents'     => Agent::when($request->service_id, function($q) use ($request){
                                return $q->where('service_id', $request->service_id);
                            })->orderBy('nom_complet', 'asc')->get(), // Corrigé ici
        ];
    }

    private function calculerStatistiques($collection, $labelPeriode)
    {
        return [
            'total'      => $collection->count(),
            'confirmes'  => $collection->filter(function($item) {
                $status = strtolower($item->statut ?? '');
                return str_contains($status, 'hon') || str_contains($status, 'conf') || str_contains($status, 'val') || str_contains($status, 'ter');
            })->count(),
            'en_attente' => $collection->filter(function($item) {
                $status = strtolower($item->statut ?? '');
                return str_contains($status, 'att') || str_contains($status, 'plan');
            })->count(),
            'annules'    => $collection->filter(function($item) {
                $status = strtolower($item->statut ?? '');
                return str_contains($status, 'ann') || str_contains($status, 'ref');
            })->count(),
            'periode'    => $labelPeriode,

            'top_directions' => $collection->groupBy(function($rdv) {
                return $rdv->agent->service->direction->nom ?? 'Non définie';
            })->map->count()->sortDesc()->take(5),

            'top_services' => $collection->groupBy(function($rdv) {
                return $rdv->agent->service->nom ?? 'Non défini';
            })->map->count()->sortDesc()->take(5),

            'top_agents' => $collection->groupBy(function($rdv) {
                $agent = $rdv->agent;
                if (!$agent) return 'Inconnu';
                // Utilisation de la colonne nom_complet confirmée par Tinker
                return $agent->nom_complet ?? 'Agent ' . $agent->id;
            })->map->count()->sortDesc()->take(5),
        ];
    }
}