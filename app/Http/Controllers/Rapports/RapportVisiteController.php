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
        // Force la langue en français pour les rapports (Lundi, Mars, etc.)
        Carbon::setLocale('fr');
    }

    /**
     * 0. Index des rapports
     */
    public function index()
    {
        return redirect()->route('rapports.visites.journalier');
    }

    /**
     * 1. Rapport Journalier des Visites
     * Correction : On définit date_debut et date_fin même ici pour éviter l'erreur 500 dans la vue
     */
    public function journalier(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        // Sécurité pour la vue : on définit date_debut et date_fin sur la même journée
        $date_debut = $date;
        $date_fin = $date;
        $type = 'visite'; 

        $data = Visite::with(['visiteur', 'agent', 'user', 'salle']) 
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'asc')
            ->get();

        $stats = $this->calculerStatistiques($data, Carbon::parse($date)->translatedFormat('l d F Y'));

<<<<<<< HEAD
        return view('rapports.visites.journalier', compact('data', 'stats', 'date', 'type'));
    }

    /**
     * 2. NOUVEAU : Rapport par Période personnalisée (De telle date à telle date)
     */
    public function periodique(Request $request)
    {
        // On récupère le début et la fin (par défaut du 1er au jour actuel)
=======
        return view('rapports.visites.journalier', compact('data', 'stats', 'date', 'date_debut', 'date_fin', 'type'));
    }

    /**
     * 2. Rapport par Période personnalisée
     */
    public function periodique(Request $request)
    {
>>>>>>> 483820c (Mise à jour 02/03/2026)
        $date_debut = $request->get('date_debut', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $date_fin = $request->get('date_fin', Carbon::now()->format('Y-m-d'));
        $type = 'visite';

        $data = Visite::with(['visiteur', 'agent', 'user', 'salle'])
            ->whereBetween('created_at', [$date_debut . ' 00:00:00', $date_fin . ' 23:59:59'])
            ->orderBy('created_at', 'asc')
            ->get();

        $label = "Période du " . Carbon::parse($date_debut)->format('d/m/Y') . " au " . Carbon::parse($date_fin)->format('d/m/Y');
        $stats = $this->calculerStatistiques($data, $label);

<<<<<<< HEAD
=======
        // Utilise la même vue journalier ou une vue périodique dédiée
>>>>>>> 483820c (Mise à jour 02/03/2026)
        return view('rapports.visites.journalier', compact('data', 'stats', 'date_debut', 'date_fin', 'type'));
    }

    /**
     * 3. Rapport Mensuel des Visites
     */
    public function mensuel(Request $request)
    {
        $mois = $request->get('mois', Carbon::now()->format('Y-m'));
        $type = 'visite';

        try {
            $dateObjet = Carbon::parse($mois . '-01');
<<<<<<< HEAD
=======
            $date_debut = $dateObjet->startOfMonth()->format('Y-m-d');
            $date_fin = $dateObjet->endOfMonth()->format('Y-m-d');
>>>>>>> 483820c (Mise à jour 02/03/2026)
            
            $data = Visite::with(['visiteur', 'agent', 'user', 'salle'])
                ->whereMonth('created_at', $dateObjet->month)
                ->whereYear('created_at', $dateObjet->year)
                ->orderBy('created_at', 'asc')
                ->get();

            $stats = $this->calculerStatistiques($data, $dateObjet->translatedFormat('F Y'));

        } catch (\Exception $e) {
            return back()->with('error', 'Format de mois invalide.');
        }

        return view('rapports.visites.mensuel', compact('data', 'stats', 'mois', 'date_debut', 'date_fin', 'type'));
    }

    /**
<<<<<<< HEAD
     * 4. Export Excel (Mis à jour pour la période)
=======
     * 4. Export Excel
>>>>>>> 483820c (Mise à jour 02/03/2026)
     */
    public function exportExcel(Request $request)
    {
        $date = $request->get('date');
        $date_debut = $request->get('date_debut');
        $date_fin = $request->get('date_fin');
        $mois = $request->get('mois');

        $query = Visite::with(['visiteur', 'agent', 'user', 'salle']);

        if ($date_debut && $date_fin) {
<<<<<<< HEAD
            // Filtrage par période personnalisée
=======
>>>>>>> 483820c (Mise à jour 02/03/2026)
            $query->whereBetween('created_at', [$date_debut . ' 00:00:00', $date_fin . ' 23:59:59']);
            $filename = "rapport_visites_du_" . $date_debut . "_au_" . $date_fin . ".xlsx";
        } elseif ($date) {
            $query->whereDate('created_at', $date);
            $filename = "rapport_visites_" . $date . ".xlsx";
        } elseif ($mois) {
<<<<<<< HEAD
            try {
                $dateObjet = Carbon::parse($mois . '-01');
                $query->whereMonth('created_at', $dateObjet->month)
                      ->whereYear('created_at', $dateObjet->year);
                $filename = "rapport_visites_mensuel_" . $mois . ".xlsx";
            } catch (\Exception $e) {
                return back()->with('error', 'Date invalide pour l\'export.');
            }
=======
            $dateObjet = Carbon::parse($mois . '-01');
            $query->whereMonth('created_at', $dateObjet->month)
                  ->whereYear('created_at', $dateObjet->year);
            $filename = "rapport_visites_mensuel_" . $mois . ".xlsx";
>>>>>>> 483820c (Mise à jour 02/03/2026)
        } else {
            $query->whereDate('created_at', Carbon::today());
            $filename = "rapport_visites_aujourdhui.xlsx";
        }

        $data = $query->orderBy('created_at', 'asc')->get();

        if ($data->isEmpty()) {
            return back()->with('warning', 'Aucune donnée disponible pour l\'export.');
        }

        return Excel::download(new VisitesExport($data), $filename);
    }

    /**
<<<<<<< HEAD
     * Méthode privée pour centraliser le calcul des statistiques
=======
     * Centralisation des statistiques avec prise en compte de la sortie
>>>>>>> 483820c (Mise à jour 02/03/2026)
     */
    private function calculerStatistiques($collection, $labelPeriode)
    {
        return [
            'total'     => $collection->count(),
            'terminees' => $collection->filter(function($item) {
<<<<<<< HEAD
                return in_array(strtolower($item->statut), ['terminee', 'terminée', 'termine', 'cloturée', 'cloturee']);
            })->count(),
            'en_cours'  => $collection->filter(function($item) {
                return in_array(strtolower($item->statut), ['en_cours', 'encours', 'actif', 'en_attente']);
=======
                // Est considéré terminé si statut explicite OU si une heure de sortie est renseignée
                return in_array(strtolower($item->statut), ['terminee', 'terminée', 'termine', 'cloturée', 'cloturee', 'sorti']) 
                       || !empty($item->heure_sortie);
            })->count(),
            'en_cours'  => $collection->filter(function($item) {
                return in_array(strtolower($item->statut), ['en_cours', 'encours', 'actif', 'en_attente']) 
                       && empty($item->heure_sortie);
>>>>>>> 483820c (Mise à jour 02/03/2026)
            })->count(),
            'periode'   => $labelPeriode
        ];
    }
}