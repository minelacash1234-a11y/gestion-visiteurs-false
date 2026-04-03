<?php

namespace App\Http\Controllers\TableauDeBord;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Models\RendezVous;
use App\Models\Alerte;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function index(): View
    {
        Carbon::setLocale('fr');
        $now = Carbon::now('Africa/Ouagadougou');
        $today = $now->toDateString();

        // 1. CORRECTION DU COMPTEUR
        // On compte les alertes qui ne sont pas résolues. 
        // Basé sur vos captures, on cible les statuts actifs.
        $alertes_count = Alerte::whereIn('statut', ['actif', 'en_cours', 'Vigilance'])->count();

        return view('tableau_de_bord.index', [
            'dateSysteme'        => $now->translatedFormat('d F Y'),
            'heureSysteme'       => $now->format('H:i'),
            
            // Compteur pour le badge du menu
            'alertes_count'      => $alertes_count,
            
            // 2. STATISTIQUES (Cartes du haut)
            'stats'              => $this->getDetailedStatistics($today, $now, $alertes_count),
            
            // 3. GRAPHIQUE
            'fluxHebdomadaire'   => $this->getMonthlyWeeksStats($now),
            
            // 4. RETARDS DE SORTIE
            'alertesRecentes'    => $this->getVisitorsInDelay($now),

            // 5. ZONE ROUGE : Alertes de Sécurité actives
            // On récupère les alertes pour les afficher dans l'encadré que vous avez entouré
            'alertesActives'     => Alerte::whereIn('statut', ['actif', 'en_cours', 'Vigilance'])
                                    ->orderBy('created_at', 'desc')
                                    ->limit(5)
                                    ->get(),
            
            // 6. PROCHAINS RENDEZ-VOUS
            'prochainsRDV'       => RendezVous::with(['visiteur', 'agent'])
                                    ->where('date_rdv', '>=', $today)
                                    ->whereIn('statut', ['confirmé', 'en_attente', 'reprogrammé']) 
                                    ->orderBy('date_rdv', 'asc')
                                    ->orderBy('heure_debut', 'asc')
                                    ->limit(5)
                                    ->get(),

            // 7. VISITEURS PRÉSENTS
            'visiteursPresents' => Visite::with(['visiteur'])
                                    ->where('statut', 'en_cours')
                                    ->orderBy('heure_entree', 'desc')
                                    ->limit(5)
                                    ->get(),
        ]);
    }

    /**
     * Calcule les compteurs pour les cartes du haut
     */
    private function getDetailedStatistics(string $today, Carbon $now, int $alertesCount): array
    {
        return [
            'visiteurs_aujourdhui'   => Visite::whereDate('heure_entree', $today)->count(),
            'rdv_aujourdhui'         => RendezVous::whereDate('date_rdv', $today)->count(),
            'total_global_visites'   => Visite::count(),
            'total_global_rdv'       => RendezVous::count(),
            'visiteurs_presents'     => Visite::where('statut', 'en_cours')->count(),
            'alertes_securite_count' => $alertesCount,

            // Alertes basées sur les dépassements d'horaires des visites
            'alertes_actives'        => Visite::where('statut', 'en_cours')
                                        ->whereNotNull('heure_sortie')
                                        ->where('heure_sortie', '<', $now)
                                        ->count(),
        ];
    }

    /**
     * Statistiques hebdomadaires pour le graphique
     */
    private function getMonthlyWeeksStats(Carbon $now): array
    {
        $visitesParSemaine = Visite::whereMonth('heure_entree', $now->month)
            ->whereYear('heure_entree', $now->year)
            ->select(
                DB::raw('CEIL(DAY(heure_entree) / 7) as semaine'), 
                DB::raw('count(*) as total')
            )
            ->groupBy('semaine')
            ->pluck('total', 'semaine');

        $stats = [];
        for ($i = 1; $i <= 5; $i++) {
            $label = "Sem. $i"; 
            $val = $visitesParSemaine->get($i, 0);
            if ($i < 5 || $val > 0) {
                $stats[$label] = $val;
            }
        }

        return $stats;
    }

    /**
     * Liste des visiteurs ayant dépassé leur heure de sortie prévue
     */
    private function getVisitorsInDelay(Carbon $now)
    {
        return Visite::with(['visiteur'])
            ->where('statut', 'en_cours')
            ->whereNotNull('heure_sortie')
            ->where('heure_sortie', '<', $now)
            ->orderBy('heure_sortie', 'asc')
            ->limit(5)
            ->get();
    }
}