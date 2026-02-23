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
            
            // 1. Statistiques détaillées (Compteurs des cartes)
            'stats'             => $this->getDetailedStatistics($today, $now),
            
            // 2. Graphique : Fréquentation mensuelle
            'fluxHebdomadaire'  => $this->getMonthlyWeeksStats($now),
            
            // 3. Alertes (Retards de sortie)
            'alertesRecentes'   => $this->getVisitorsInDelay($now),
            
            // 4. À VENIR : Prochains rendez-vous
            // Note : Harmonisation des statuts avec la base de données
            'prochainsRDV'      => RendezVous::with(['visiteur'])
                                    ->where('date_rendez_vous', '>=', $today)
                                    ->whereIn('statut', ['programmé', 'confirmé', 'en_attente']) 
                                    ->orderBy('date_rendez_vous', 'asc')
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
     * Calcule les compteurs pour les cartes du haut et le monitoring
     */
    private function getDetailedStatistics(string $today, Carbon $now): array
    {
        return [
            // Stats du jour
            'visiteurs_aujourdhui' => Visite::whereDate('heure_entree', $today)->count(),
            'rdv_aujourdhui'       => RendezVous::whereDate('date_rendez_vous', $today)->count(),
            
            // Stats globales
            'total_global_visites' => Visite::count(),
            'total_global_rdv'     => RendezVous::count(),
            
            // Monitoring Temps Réel
            'visiteurs_presents'   => Visite::where('statut', 'en_cours')->count(),
            'alertes_actives'      => Visite::where('statut', 'en_cours')
                                        ->whereNotNull('heure_sortie_prevue')
                                        ->where('heure_sortie_prevue', '<', $now)
                                        ->count(),
        ];
    }

    /**
     * Prépare les données pour le graphique (Visites groupées par semaine)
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
            $stats["Sem. $i"] = $visitesParSemaine->get($i, 0);
        }

        if ($stats['Sem. 5'] === 0) unset($stats['Sem. 5']);

        return $stats;
    }

    /**
     * Récupère les visiteurs en dépassement de temps
     */
    private function getVisitorsInDelay(Carbon $now)
    {
        return Visite::with(['visiteur'])
            ->where('statut', 'en_cours')
            ->whereNotNull('heure_sortie_prevue')
            ->where('heure_sortie_prevue', '<', $now)
            ->orderBy('heure_sortie_prevue', 'asc')
            ->limit(5)
            ->get();
    }
}