<?php

namespace App\Http\Controllers\TableauDeBord;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Models\RendezVous;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function index(): View
    {
        Carbon::setLocale('fr');
        $now = Carbon::now();
        $today = $now->toDateString();

        return view('tableau_de_bord.index', [
            'dateSysteme'       => $now->translatedFormat('d F Y'),
            'heureSysteme'      => $now->format('H:i'),
            
            // 1. Statistiques détaillées (Compteurs)
            'stats'             => $this->getDetailedStatistics($today, $now),
            
            // 2. Graphique : Fréquentation mensuelle
            'fluxHebdomadaire'  => $this->getMonthlyWeeksStats($now),
            
            // 3. Alertes (Retards de sortie basés sur heure_sortie)
            'alertesRecentes'   => $this->getVisitorsInDelay($now),
            
            // 4. À VENIR : Prochains rendez-vous
            'prochainsRDV'      => RendezVous::with(['visiteur', 'agent'])
                                    ->where('date_rdv', '>=', $today)
                                    ->whereIn('statut', ['confirmé', 'en_attente', 'reprogrammé']) 
                                    ->orderBy('date_rdv', 'asc')
                                    ->orderBy('heure_debut', 'asc')
                                    ->limit(5)
                                    ->get(),

            // 5. PRÉSENTS : Visiteurs actuellement sur place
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
    private function getDetailedStatistics(string $today, Carbon $now): array
    {
        return [
            'visiteurs_aujourdhui' => Visite::whereDate('heure_entree', $today)->count(),
            'rdv_aujourdhui'       => RendezVous::whereDate('date_rdv', $today)->count(),
            'total_global_visites' => Visite::count(),
            'total_global_rdv'     => RendezVous::count(),
            'visiteurs_presents'   => Visite::where('statut', 'en_cours')->count(),
            
            // Détection des dépassements (visites en cours dont l'heure de sortie prévue est passée)
            'alertes_actives'      => Visite::where('statut', 'en_cours')
                                        ->whereNotNull('heure_sortie')
                                        ->where('heure_sortie', '<', $now)
                                        ->count(),
        ];
    }

    /**
     * Prépare les données pour le graphique hebdomadaire du mois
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
            $stats[$label] = $visitesParSemaine->get($i, 0);
        }

        // Supprime la semaine 5 si elle est vide (mois de 28 jours par ex.)
        if (isset($stats['Sem. 5']) && $stats['Sem. 5'] === 0) {
            unset($stats['Sem. 5']);
        }

        return $stats;
    }

    /**
     * Récupère les visiteurs en dépassement de temps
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