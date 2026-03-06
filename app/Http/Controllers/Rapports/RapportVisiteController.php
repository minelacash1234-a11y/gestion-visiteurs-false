<?php

namespace App\Http\Controllers\Rapports;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Models\Direction;
use App\Models\Service;
use App\Models\Agent; 
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\VisitesExport;
use Maatwebsite\Excel\Facades\Excel;

class RapportVisiteController extends Controller
{
    public function __construct()
    {
        Carbon::setLocale('fr');
    }

    public function index()
    {
        return redirect()->route('rapports.visites.journalier');
    }

    /**
     * Charge les données nécessaires aux filtres (Directions, Services, Agents)
     * Corrigé avec la colonne 'nom_complet' confirmée via Tinker.
     */
    private function getFilterData()
    {
        return [
            'directions' => Direction::orderBy('nom', 'asc')->get(),
            'services'   => Service::orderBy('nom', 'asc')->get(),
            'agents'     => Agent::orderBy('nom_complet', 'asc')->get(),
        ];
    }

    /**
     * Applique les filtres de Direction, Service et Agent à la requête
     */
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

        return $query;
    }

    public function journalier(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $type = 'visite'; 

        $query = Visite::with(['visiteur', 'agent.direction', 'agent.service', 'user', 'salle']) 
            ->whereDate('created_at', $date);

        $query = $this->appliquerFiltres($query, $request);

        $data = $query->orderByRaw("CASE 
                WHEN LOWER(statut) LIKE 'présent%' OR LOWER(statut) LIKE 'en_cours%' THEN 1 
                ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = $this->calculerStatistiques($data, Carbon::parse($date)->translatedFormat('l d F Y'));
        
        return view('rapports.visites.journalier', array_merge([
            'data' => $data, 
            'stats' => $stats, 
            'date' => $date, 
            'date_debut' => $date, 
            'date_fin' => $date, 
            'type' => $type
        ], $this->getFilterData()));
    }

    public function periodique(Request $request)
    {
        $date_debut = $request->get('date_debut', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $date_fin = $request->get('date_fin', Carbon::now()->format('Y-m-d'));
        $type = 'visite';

        $query = Visite::with(['visiteur', 'agent.direction', 'agent.service', 'user', 'salle'])
            ->whereBetween('created_at', [$date_debut . ' 00:00:00', $date_fin . ' 23:59:59']);

        $query = $this->appliquerFiltres($query, $request);

        $data = $query->orderByRaw("CASE 
                WHEN LOWER(statut) LIKE 'présent%' OR LOWER(statut) LIKE 'en_cours%' THEN 1 
                ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->get();

        $label = "Période du " . Carbon::parse($date_debut)->format('d/m/Y') . " au " . Carbon::parse($date_fin)->format('d/m/Y');
        $stats = $this->calculerStatistiques($data, $label);

        return view('rapports.visites.journalier', array_merge([
            'data' => $data, 
            'stats' => $stats, 
            'date_debut' => $date_debut, 
            'date_fin' => $date_fin, 
            'type' => $type
        ], $this->getFilterData()));
    }

    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));
        $type = 'visite';

        try {
            $dateObjet = Carbon::parse($mois . '-01');
            $date_debut = $dateObjet->copy()->startOfMonth()->format('Y-m-d');
            $date_fin = $dateObjet->copy()->endOfMonth()->format('Y-m-d');
            
            $query = Visite::with(['visiteur', 'agent.direction', 'agent.service', 'user', 'salle'])
                ->whereMonth('created_at', $dateObjet->month)
                ->whereYear('created_at', $dateObjet->year);

            $query = $this->appliquerFiltres($query, $request);

            $data = $query->orderBy('created_at', 'desc')->get();

            $stats = $this->calculerStatistiques($data, $dateObjet->translatedFormat('F Y'));

        } catch (\Exception $e) {
            return back()->with('error', 'Format de mois invalide.');
        }

        return view('rapports.visites.mensuel', array_merge([
            'data' => $data, 
            'stats' => $stats, 
            'mois' => $mois, 
            'date_debut' => $date_debut, 
            'date_fin' => $date_fin, 
            'type' => $type
        ], $this->getFilterData()));
    }

    public function exportExcel(Request $request)
    {
        $date_debut = $request->get('date_debut');
        $date_fin = $request->get('date_fin');
        $date = $request->get('date');
        $mois = $request->get('mois');

        $query = Visite::with(['visiteur', 'agent', 'user', 'salle']);
        $query = $this->appliquerFiltres($query, $request);

        if ($date_debut && $date_fin) {
            $query->whereBetween('created_at', [$date_debut . ' 00:00:00', $date_fin . ' 23:59:59']);
            $filename = "rapport_visites_du_{$date_debut}_au_{$date_fin}.xlsx";
        } elseif ($date) {
            $query->whereDate('created_at', $date);
            $filename = "rapport_visites_{$date}.xlsx";
        } elseif ($mois) {
            $dateObjet = Carbon::parse($mois . '-01');
            $query->whereMonth('created_at', $dateObjet->month)->whereYear('created_at', $dateObjet->year);
            $filename = "rapport_visites_mensuel_{$mois}.xlsx";
        } else {
            $query->whereDate('created_at', Carbon::today());
            $filename = "rapport_visites_aujourdhui.xlsx";
        }

        $data = $query->get();

        if ($data->isEmpty()) {
            return back()->with('warning', 'Aucune donnée disponible pour l\'export.');
        }

        return Excel::download(new VisitesExport($data), $filename);
    }

    private function calculerStatistiques($collection, $labelPeriode)
    {
        return [
            'total'     => $collection->count(),
            'terminees' => $collection->filter(function($item) {
                $status = strtolower($item->statut ?? '');
                return in_array($status, ['terminee', 'terminée', 'sorti', 'cloturée', 'cloturee']) 
                       || !empty($item->heure_sortie);
            })->count(),
            'en_cours'  => $collection->filter(function($item) {
                $status = strtolower($item->statut ?? '');
                return (str_contains($status, 'présent') || str_contains($status, 'cours')) 
                       && empty($item->heure_sortie);
            })->count(),
            'periode'   => $labelPeriode
        ];
    }
}