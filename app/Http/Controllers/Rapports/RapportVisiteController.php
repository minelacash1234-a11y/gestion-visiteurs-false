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
use Illuminate\Support\Facades\DB;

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

    private function getFilterData()
    {
        return [
            'directions' => Direction::orderBy('nom', 'asc')->get(),
            'services'   => Service::orderBy('nom', 'asc')->get(),
            'agents'     => Agent::orderBy('nom_complet', 'asc')->get(),
        ];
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

        return $query;
    }

    public function journalier(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        $query = Visite::with(['visiteur', 'agent.service.direction', 'user', 'salle']) 
            ->whereDate('created_at', $date);

        $query = $this->appliquerFiltres($query, $request);

        $data = $query->orderByRaw("CASE 
                WHEN LOWER(statut) LIKE 'présent%' OR LOWER(statut) LIKE 'en_cours%' THEN 1 
                ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = $this->calculerStatistiques($data, Carbon::parse($date)->translatedFormat('l d F Y'));
        
        // CORRIGÉ : On utilise 'journalier' car 'periodique.blade.php' n'existe pas
        return view('rapports.visites.journalier', array_merge([
            'data' => $data, 
            'stats' => $stats, 
            'date' => $date,
            'date_debut' => $date, 
            'date_fin' => $date,
            'type' => 'visite'
        ], $this->getFilterData()));
    }

    public function periodique(Request $request)
    {
        $date_debut = $request->get('date_debut', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $date_fin = $request->get('date_fin', Carbon::now()->format('Y-m-d'));

        $query = Visite::with(['visiteur', 'agent.service.direction', 'user', 'salle'])
            ->whereBetween('created_at', [$date_debut . ' 00:00:00', $date_fin . ' 23:59:59']);

        $query = $this->appliquerFiltres($query, $request);

        $data = $query->orderByRaw("CASE 
                WHEN LOWER(statut) LIKE 'présent%' OR LOWER(statut) LIKE 'en_cours%' THEN 1 
                ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->get();

        $label = "Période du " . Carbon::parse($date_debut)->format('d/m/Y') . " au " . Carbon::parse($date_fin)->format('d/m/Y');
        $stats = $this->calculerStatistiques($data, $label);

        // CORRIGÉ : On utilise 'journalier'
        return view('rapports.visites.journalier', array_merge([
            'data' => $data, 
            'stats' => $stats, 
            'date_debut' => $date_debut, 
            'date_fin' => $date_fin,
            'type' => 'visite'
        ], $this->getFilterData()));
    }

    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));
        $dateObjet = Carbon::parse($mois . '-01');
        
        $query = Visite::with(['visiteur', 'agent.service.direction', 'user', 'salle'])
            ->whereMonth('created_at', $dateObjet->month)
            ->whereYear('created_at', $dateObjet->year);

        $query = $this->appliquerFiltres($query, $request);
        $data = $query->orderBy('created_at', 'desc')->get();

        $stats = $this->calculerStatistiques($data, $dateObjet->translatedFormat('F Y'));

        return view('rapports.visites.journalier', array_merge([
            'data' => $data, 
            'stats' => $stats, 
            'mois' => $mois,
            'date_debut' => $dateObjet->startOfMonth()->format('Y-m-d'),
            'date_fin' => $dateObjet->endOfMonth()->format('Y-m-d'),
            'type' => 'visite'
        ], $this->getFilterData()));
    }

    private function calculerStatistiques($collection, $labelPeriode)
    {
        $total = $collection->count();
        $terminees = $collection->filter(function($item) {
            $status = strtolower($item->statut ?? '');
            return in_array($status, ['terminee', 'terminée', 'sorti', 'cloturée', 'cloturee']) 
                   || !empty($item->heure_sortie);
        })->count();

        $topDirections = [];
        $topServices = [];
        $topAgents = [];

        foreach($collection as $v) {
            if($v->agent) {
                $agentName = $v->agent->nom_complet;
                $topAgents[$agentName] = ($topAgents[$agentName] ?? 0) + 1;
                if($v->agent->service) {
                    $serviceName = $v->agent->service->nom;
                    $topServices[$serviceName] = ($topServices[$serviceName] ?? 0) + 1;
                    if($v->agent->service->direction) {
                        $dirName = $v->agent->service->direction->nom;
                        $topDirections[$dirName] = ($topDirections[$dirName] ?? 0) + 1;
                    }
                }
            }
        }

        arsort($topDirections);
        arsort($topServices);
        arsort($topAgents);

        return [
            'total'           => $total,
            'terminees'       => $terminees,
            'en_cours'        => $total - $terminees,
            'periode'         => $labelPeriode,
            'top_directions'  => array_slice($topDirections, 0, 5),
            'top_services'    => array_slice($topServices, 0, 5),
            'top_agents'      => array_slice($topAgents, 0, 5),
        ];
    }

    public function exportExcel(Request $request)
    {
        $query = Visite::with(['visiteur', 'agent', 'user']);
        $query = $this->appliquerFiltres($query, $request);

        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereBetween('created_at', [$request->date_debut . ' 00:00:00', $request->date_fin . ' 23:59:59']);
        }

        $data = $query->get();
        return Excel::download(new VisitesExport($data), 'rapport_visites.xlsx');
    }
}