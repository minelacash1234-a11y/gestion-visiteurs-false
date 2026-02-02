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
     * 1. Rapport Journalier
     */
    public function journalier(Request $request)
    {
        // Validation de la date pour éviter les erreurs de format
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        $visites = Visite::with(['visiteur', 'user'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'asc')
            ->get();

        $stats = [
            'total' => $visites->count(),
            'terminees' => $visites->where('statut', 'terminee')->count(),
            'en_cours' => $visites->where('statut', 'en_cours')->count(),
            'periode' => Carbon::parse($date)->translatedFormat('l d F Y')
        ];

        return view('rapports.visites.journalier', compact('visites', 'stats', 'date'));
    }

    /**
     * 2. Rapport Hebdomadaire
     */
    public function hebdomadaire(Request $request)
    {
        // Format attendu par l'input type="week" : 2026-W05
        $semaineInput = $request->get('semaine', Carbon::now()->format('Y-\WW'));
        
        try {
            $annee = substr($semaineInput, 0, 4);
            $semaineNumero = substr($semaineInput, 6);
            $dateSemaine = Carbon::now()->setISODate($annee, $semaineNumero);

            $debutSemaine = $dateSemaine->startOfWeek()->format('Y-m-d 00:00:00');
            $finSemaine = $dateSemaine->endOfWeek()->format('Y-m-d 23:59:59');

            $visites = Visite::with(['visiteur', 'user'])
                ->whereBetween('created_at', [$debutSemaine, $finSemaine])
                ->orderBy('created_at', 'asc')
                ->get();
        } catch (\Exception $e) {
            return back()->with('error', 'Format de semaine invalide.');
        }

        return view('rapports.visites.hebdomadaire', compact('visites', 'semaineInput'));
    }

    /**
     * 3. Rapport Mensuel
     */
    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));
        
        try {
            $debutMois = Carbon::parse($mois)->startOfMonth()->format('Y-m-d 00:00:00');
            $finMois = Carbon::parse($mois)->endOfMonth()->format('Y-m-d 23:59:59');

            $visites = Visite::with(['visiteur', 'user'])
                ->whereBetween('created_at', [$debutMois, $finMois])
                ->orderBy('created_at', 'asc')
                ->get();
        } catch (\Exception $e) {
            return back()->with('error', 'Format de mois invalide.');
        }

        return view('rapports.visites.mensuel', compact('visites', 'mois'));
    }

    /**
     * 4. Export Excel Polyvalent
     * Cette version permet d'exporter soit un jour, soit un mois
     */
    public function exportExcel(Request $request)
    {
        $date = $request->get('date');
        $mois = $request->get('mois');

        $query = Visite::with(['visiteur', 'user']);

        if ($date) {
            $query->whereDate('created_at', $date);
            $filename = "rapport_journalier_{$date}.xlsx";
        } elseif ($mois) {
            $query->whereBetween('created_at', [
                Carbon::parse($mois)->startOfMonth(),
                Carbon::parse($mois)->endOfMonth()
            ]);
            $filename = "rapport_mensuel_{$mois}.xlsx";
        } else {
            $query->whereDate('created_at', now());
            $filename = "rapport_visites_aujourdhui.xlsx";
        }

        $visites = $query->orderBy('created_at', 'asc')->get();

        return Excel::download(new VisitesExport($visites), $filename);
    }
}