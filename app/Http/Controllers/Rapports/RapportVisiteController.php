<?php

namespace App\Http\Controllers\Rapports;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\VisitesExport;
use Maatwebsite\Excel\Facades\Excel;

class RapportVisiteController extends Controller
{
    public function __construct()
    {
        // Force la langue en français pour les rapports
        Carbon::setLocale('fr');
    }

    public function index()
    {
        return redirect()->route('rapports.visites.journalier');
    }

    /**
     * 1. Rapport Journalier
     */
    public function journalier(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        $date_debut = $date;
        $date_fin = $date;
        $type = 'visite'; 

        $data = Visite::with(['visiteur', 'agent', 'user', 'salle']) 
            ->whereDate('created_at', $date)
            /* TRI SPÉCIFIQUE : 
               1. Les 'PRÉSENT' (ou en cours) en premier (statut = 1), les autres après.
               2. Pour les présents : tri par heure d'arrivée (created_at) DESC (le dernier arrivé en haut).
               3. Pour les sortis : tri par heure de sortie DESC (le dernier sorti en haut).
            */
            ->orderByRaw("CASE 
                WHEN LOWER(statut) LIKE 'présent%' OR LOWER(statut) LIKE 'en_cours%' THEN 1 
                ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = $this->calculerStatistiques($data, Carbon::parse($date)->translatedFormat('l d F Y'));

        return view('rapports.visites.journalier', compact('data', 'stats', 'date', 'date_debut', 'date_fin', 'type'));
    }

    /**
     * 2. Rapport Périodique
     */
    public function periodique(Request $request)
    {
        $date_debut = $request->get('date_debut', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $date_fin = $request->get('date_fin', Carbon::now()->format('Y-m-d'));
        $type = 'visite';

        $data = Visite::with(['visiteur', 'agent', 'user', 'salle'])
            ->whereBetween('created_at', [$date_debut . ' 00:00:00', $date_fin . ' 23:59:59'])
            // Même logique de tri que le journalier
            ->orderByRaw("CASE 
                WHEN LOWER(statut) LIKE 'présent%' OR LOWER(statut) LIKE 'en_cours%' THEN 1 
                ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->get();

        $label = "Période du " . Carbon::parse($date_debut)->format('d/m/Y') . " au " . Carbon::parse($date_fin)->format('d/m/Y');
        $stats = $this->calculerStatistiques($data, $label);

        return view('rapports.visites.journalier', compact('data', 'stats', 'date_debut', 'date_fin', 'type'));
    }

    /**
     * 3. Rapport Mensuel
     */
    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));
        $type = 'visite';

        try {
            $dateObjet = Carbon::parse($mois . '-01');
            $date_debut = $dateObjet->copy()->startOfMonth()->format('Y-m-d');
            $date_fin = $dateObjet->copy()->endOfMonth()->format('Y-m-d');
            
            $data = Visite::with(['visiteur', 'agent', 'user', 'salle'])
                ->whereMonth('created_at', $dateObjet->month)
                ->whereYear('created_at', $dateObjet->year)
                ->orderByRaw("CASE 
                    WHEN LOWER(statut) LIKE 'présent%' OR LOWER(statut) LIKE 'en_cours%' THEN 1 
                    ELSE 2 END")
                ->orderBy('created_at', 'desc')
                ->get();

            $stats = $this->calculerStatistiques($data, $dateObjet->translatedFormat('F Y'));

        } catch (\Exception $e) {
            return back()->with('error', 'Format de mois invalide.');
        }

        return view('rapports.visites.mensuel', compact('data', 'stats', 'mois', 'date_debut', 'date_fin', 'type'));
    }

    /**
     * 4. Export Excel (Maintient le tri de la vue)
     */
    public function exportExcel(Request $request)
    {
        $date_debut = $request->get('date_debut');
        $date_fin = $request->get('date_fin');
        $date = $request->get('date');
        $mois = $request->get('mois');

        $query = Visite::with(['visiteur', 'agent', 'user', 'salle']);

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

        $data = $query->orderByRaw("CASE 
                WHEN LOWER(statut) LIKE 'présent%' OR LOWER(statut) LIKE 'en_cours%' THEN 1 
                ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->get();

        if ($data->isEmpty()) {
            return back()->with('warning', 'Aucune donnée disponible pour l\'export.');
        }

        return Excel::download(new VisitesExport($data), $filename);
    }

    /**
     * Statistiques centralisées
     */
    private function calculerStatistiques($collection, $labelPeriode)
    {
        return [
            'total'     => $collection->count(),
            'terminees' => $collection->filter(function($item) {
                return in_array(strtolower($item->statut), ['terminee', 'terminée', 'sorti', 'cloturée']) 
                       || !empty($item->heure_sortie);
            })->count(),
            'en_cours'  => $collection->filter(function($item) {
                return (str_contains(strtolower($item->statut), 'présent') || str_contains(strtolower($item->statut), 'cours')) 
                       && empty($item->heure_sortie);
            })->count(),
            'periode'   => $labelPeriode
        ];
    }
}