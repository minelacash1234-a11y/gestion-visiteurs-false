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
        // Force la langue en français pour les formats de date
        Carbon::setLocale('fr');
    }

    /**
     * 0. Index des rapports (Correction de la route avec underscore)
     */
    public function index_rdv()
    {
        return redirect()->route('rapports.rendez_vous.journalier');
    }

    /**
     * 1. Rapport Journalier
     */
    public function journalier(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        $type = 'rendezvous';

        $rendezVous = RendezVous::with(['visiteur', 'agent'])
            ->whereDate('date_rdv', $date)
            ->orderBy('heure_debut', 'asc')
            ->get();

        $stats = $this->calculerStatistiques($rendezVous, Carbon::parse($date)->translatedFormat('l d F Y'));

        return view('rapports.rendezvous.journalier', compact('rendezVous', 'stats', 'date', 'type'));
    }

    /**
     * 2. NOUVEAU : Rapport par Période personnalisée (Pour checker de date à date)
     */
    public function periodique(Request $request)
    {
        $date_debut = $request->get('date_debut', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $date_fin = $request->get('date_fin', Carbon::now()->format('Y-m-d'));
        $type = 'rendezvous';

        $rendezVous = RendezVous::with(['visiteur', 'agent'])
            ->whereBetween('date_rdv', [$date_debut, $date_fin])
            ->orderBy('date_rdv', 'asc')
            ->orderBy('heure_debut', 'asc')
            ->get();

        $label = "Période du " . Carbon::parse($date_debut)->format('d/m/Y') . " au " . Carbon::parse($date_fin)->format('d/m/Y');
        $stats = $this->calculerStatistiques($rendezVous, $label);

        return view('rapports.rendezvous.journalier', compact('rendezVous', 'stats', 'date_debut', 'date_fin', 'type'));
    }

    /**
     * 3. Rapport Mensuel
     */
    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));
        $type = 'rendezvous';

        try {
            $dateObjet = Carbon::parse($mois . '-01');
            
            $rendezVous = RendezVous::with(['visiteur', 'agent'])
                ->whereMonth('date_rdv', $dateObjet->month)
                ->whereYear('date_rdv', $dateObjet->year)
                ->orderBy('date_rdv', 'asc')
                ->orderBy('heure_debut', 'asc')
                ->get();

            $stats = $this->calculerStatistiques($rendezVous, $dateObjet->translatedFormat('F Y'));

        } catch (\Exception $e) {
            return back()->with('error', 'Format de mois invalide.');
        }

        return view('rapports.rendezvous.mensuel', compact('rendezVous', 'stats', 'mois', 'type'));
    }

    /**
     * 4. Export Excel (Mis à jour pour supporter la période)
     */
    public function export(Request $request)
    {
        $date = $request->get('date');
        $date_debut = $request->get('date_debut');
        $date_fin = $request->get('date_fin');
        $mois = $request->get('mois');

        $query = RendezVous::with(['visiteur', 'agent']);

        if ($date_debut && $date_fin) {
            // Cas du rapport périodique
            $query->whereBetween('date_rdv', [$date_debut, $date_fin]);
            $filename = "registre_rdv_du_" . $date_debut . "_au_" . $date_fin . ".xlsx";
        } elseif ($date) {
            $query->whereDate('date_rdv', $date);
            $filename = "registre_rdv_" . $date . ".xlsx";
        } elseif ($mois) {
            try {
                $dateObjet = Carbon::parse($mois . '-01');
                $query->whereMonth('date_rdv', $dateObjet->month)
                      ->whereYear('date_rdv', $dateObjet->year);
                $filename = "registre_rdv_mensuel_" . $mois . ".xlsx";
            } catch (\Exception $e) {
                return back()->with('error', 'Date invalide pour l\'export.');
            }
        } else {
            $query->whereDate('date_rdv', Carbon::today());
            $filename = "registre_rdv_aujourdhui.xlsx";
        }

        $data = $query->orderBy('date_rdv', 'asc')
                      ->orderBy('heure_debut', 'asc')
                      ->get();

        if ($data->isEmpty()) {
            return back()->with('info', 'Aucune donnée à exporter pour cette période.');
        }

        return Excel::download(new RendezVousExport($data), $filename);
    }

    /**
     * Calcul des KPIs (Inchangé mais fiable)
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