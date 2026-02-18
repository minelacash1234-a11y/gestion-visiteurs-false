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
    /**
     * 0. Index des rapports
     * Redirige vers le journalier pour éviter une page vide.
     */
    public function index()
    {
        return redirect()->route('rapports.visites.journalier');
    }

    /**
     * 1. Rapport Journalier des Visites
     */
    public function journalier(Request $request)
    {
        // On récupère la date ou celle d'aujourd'hui par défaut
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $type = 'visite'; 

        // Récupération des données avec toutes les relations nécessaires
        // J'ai ajouté 'agent' car tu en as besoin pour l'affichage
        $data = Visite::with(['visiteur', 'agent', 'user', 'salle']) 
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'asc')
            ->get();

        // Calcul des statistiques
        $stats = [
            'total'     => $data->count(),
            'terminees' => $data->where('statut', 'terminee')->count(),
            'en_cours'  => $data->where('statut', 'en_cours')->count(),
            'periode'   => Carbon::parse($date)->translatedFormat('l d F Y')
        ];

        // IMPORTANT : Vérifie que le fichier journalier.blade.php existe dans ce dossier
        return view('rapports.visites.journalier', compact('data', 'stats', 'date', 'type'));
    }

    /**
     * 2. Rapport Mensuel des Visites
     */
    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));
        $type = 'visite';

        try {
            $dateObjet = Carbon::parse($mois . '-01'); // Précision du jour pour le parsing
            
            $data = Visite::with(['visiteur', 'agent', 'user', 'salle'])
                ->whereMonth('created_at', $dateObjet->month)
                ->whereYear('created_at', $dateObjet->year)
                ->orderBy('created_at', 'asc')
                ->get();

            $stats = [
                'total'     => $data->count(),
                'terminees' => $data->where('statut', 'terminee')->count(),
                'en_cours'  => $data->where('statut', 'en_cours')->count(),
                'periode'   => $dateObjet->translatedFormat('F Y')
            ];
        } catch (\Exception $e) {
            return back()->with('error', 'Format de mois invalide.');
        }

        return view('rapports.visites.mensuel', compact('data', 'stats', 'mois', 'type'));
    }

    /**
     * 3. Export Excel
     */
    public function exportExcel(Request $request)
    {
        $date = $request->get('date');
        $mois = $request->get('mois');

        $query = Visite::with(['visiteur', 'agent', 'user', 'salle']);

        if ($date) {
            $query->whereDate('created_at', $date);
            $filename = "rapport_visites_{$date}.xlsx";
        } elseif ($mois) {
            $dateObjet = Carbon::parse($mois . '-01');
            $query->whereMonth('created_at', $dateObjet->month)
                  ->whereYear('created_at', $dateObjet->year);
            $filename = "rapport_visites_{$mois}.xlsx";
        } else {
            $query->whereDate('created_at', Carbon::today());
            $filename = "rapport_visites_aujourdhui.xlsx";
        }

        $data = $query->orderBy('created_at', 'asc')->get();

        if ($data->isEmpty()) {
            return back()->with('warning', 'Aucune donnée disponible pour l\'export.');
        }

        // Vérification de l'existence de la classe d'export pour éviter un crash
        if (!class_exists('App\Exports\VisitesExport')) {
            return back()->with('error', 'Le module d\'export (VisitesExport) n\'est pas encore configuré.');
        }

        return Excel::download(new VisitesExport($data), $filename);
    }
}