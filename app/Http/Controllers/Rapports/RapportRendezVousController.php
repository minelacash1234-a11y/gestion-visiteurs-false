<?php

namespace App\Http\Controllers\Rapports;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RendezVousExport;

class RapportRendezVousController extends Controller
{
    public function __construct()
    {
        // Force la langue en français pour les formats de date (Lundi, Janvier, etc.)
        Carbon::setLocale('fr');
    }

    /**
     * 0. Index des rapports (Redirection)
     * Évite l'erreur "View not found" en redirigeant vers le rapport journalier.
     */
    public function index()
    {
        return redirect()->route('rapports.rendezvous.journalier');
    }

    /**
     * 1. Rapport Journalier
     */
    public function journalier(Request $request)
    {
        // On récupère la date, sinon aujourd'hui par défaut
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $type = 'rendezvous';

        // Récupération avec relations et tri chronologique
        $rendezVous = RendezVous::with(['visiteur', 'agent'])
            ->whereDate('date_rendez_vous', $date)
            ->orderBy('heure_debut', 'asc')
            ->get();

        // Calcul des statistiques (KPIs) via la méthode privée
        $stats = $this->calculerStatistiques($rendezVous, Carbon::parse($date)->translatedFormat('l d F Y'));

        return view('rapports.rendezvous.journalier', compact('rendezVous', 'stats', 'date', 'type'));
    }

    /**
     * 2. Rapport Mensuel
     */
    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));
        $type = 'rendezvous';

        try {
            $dateObjet = Carbon::parse($mois . '-01');
            
            $rendezVous = RendezVous::with(['visiteur', 'agent'])
                ->whereMonth('date_rendez_vous', $dateObjet->month)
                ->whereYear('date_rendez_vous', $dateObjet->year)
                ->orderBy('date_rendez_vous', 'asc')
                ->orderBy('heure_debut', 'asc')
                ->get();

            $stats = $this->calculerStatistiques($rendezVous, $dateObjet->translatedFormat('F Y'));

        } catch (\Exception $e) {
            return back()->with('error', 'Format de mois invalide.');
        }

        return view('rapports.rendezvous.mensuel', compact('rendezVous', 'stats', 'mois', 'type'));
    }

    /**
     * 3. Export Excel
     */
    public function export(Request $request)
    {
        $date = $request->get('date');
        $mois = $request->get('mois');

        $query = RendezVous::with(['visiteur', 'agent']);

        if ($date) {
            $query->whereDate('date_rendez_vous', $date);
            $filename = "registre_rdv_" . $date . ".xlsx";
        } elseif ($mois) {
            try {
                $dateObjet = Carbon::parse($mois . '-01');
                $query->whereMonth('date_rendez_vous', $dateObjet->month)
                      ->whereYear('date_rendez_vous', $dateObjet->year);
                $filename = "registre_rdv_mensuel_" . $mois . ".xlsx";
            } catch (\Exception $e) {
                return back()->with('error', 'Date invalide pour l\'export.');
            }
        } else {
            $query->whereDate('date_rendez_vous', Carbon::today());
            $filename = "registre_rdv_aujourdhui.xlsx";
        }

        $data = $query->orderBy('date_rendez_vous', 'asc')
                      ->orderBy('heure_debut', 'asc')
                      ->get();

        if ($data->isEmpty()) {
            return back()->with('info', 'Aucune donnée à exporter pour cette période.');
        }

        // Sécurité : vérification de la classe d'export avant exécution
        if (!class_exists(RendezVousExport::class)) {
            return back()->with('error', 'Le module d\'export (RendezVousExport) n\'est pas installé.');
        }

        return Excel::download(new RendezVousExport($data), $filename);
    }

    /**
     * Méthode privée pour centraliser le calcul des KPIs
     * Assure que les règles de comptage sont les mêmes partout
     */
    private function calculerStatistiques($collection, $labelPeriode)
    {
        return [
            'total'      => $collection->count(),
            'confirmes'  => $collection->filter(function($item) {
                return in_array(strtolower($item->statut), ['termine', 'honore', 'honoré', 'confirme', 'confirmé']);
            })->count(),
            'en_attente' => $collection->filter(function($item) {
                return in_array(strtolower($item->statut), ['en_attente', 'planifie', 'planifié']);
            })->count(),
            'annules'    => $collection->filter(function($item) {
                return in_array(strtolower($item->statut), ['annule', 'annulé', 'refuse', 'refusé']);
            })->count(),
            'periode'    => $labelPeriode
        ];
    }
}