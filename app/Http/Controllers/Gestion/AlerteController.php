<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Models\Visiteur;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AlerteController extends Controller
{
    /**
     * 1. Tableau de bord des alertes
     */
    public function index()
    {
        try {
            $now = Carbon::now();

            // A. GESTION DES RETARDS (Sortie prévue dépassée)
            $retards = Visite::with(['visiteur', 'user'])
                ->where('statut', 'en_cours')
                ->whereNotNull('heure_sortie_prevue')
                ->where('heure_sortie_prevue', '<', $now)
                ->get()
                ->map(function ($visite) use ($now) {
                    // Calcul propre de la durée de dépassement
                    $prevue = Carbon::parse($visite->heure_sortie_prevue);
                    $visite->retard_minutes = $now->gt($prevue) ? (int) $now->diffInMinutes($prevue) : 0;
                    return $visite;
                });

            // B. BADGES NON RESTITUÉS (Visites terminées mais badge oublié)
            // Note : statut 'terminee' avec deux 'e' pour correspondre à votre migration
            $badgesOublies = Visite::with(['visiteur'])
                ->where('statut', 'terminee')
                ->whereNull('badge_restitue_at')
                ->get();

            // C. PRÉSENCES PROLONGÉES (> 8h sur site)
            $presencesLongues = Visite::with(['visiteur'])
                ->where('statut', 'en_cours')
                ->where('heure_entree', '<', $now->copy()->subHours(8))
                ->get();

            // D. TENTATIVES DE BLACKLIST (Aujourd'hui)
            $alertesBlacklist = Visiteur::where('statut', 'bloqué')
                ->whereDate('updated_at', Carbon::today())
                ->get();

            // E. ANALYSE DE LA CAPACITÉ
            $totalSurSite = Visite::where('statut', 'en_cours')->count();
            $seuilSurcharge = config('app.seuil_surcharge', 50);

            $stats = [
                'count_retards' => $retards->count(),
                'count_badges'  => $badgesOublies->count(),
                'surcharge'     => [
                    'active' => $totalSurSite >= $seuilSurcharge,
                    'count'  => $totalSurSite
                ],
                'risque_global' => $this->evaluerRisqueSite($retards->count(), $totalSurSite, $seuilSurcharge),
                'last_update'   => $now->format('H:i:s'),
            ];

            return view('alertes.index', compact(
                'retards', 
                'badgesOublies', 
                'presencesLongues', 
                'alertesBlacklist', 
                'stats'
            ));

        } catch (\Exception $e) {
            Log::error("Erreur Monitoring Alertes : " . $e->getMessage());
            return back()->with('error', 'Erreur système lors du chargement des alertes.');
        }
    }

    /**
     * 2. Forcer la clôture d'une visite ou la restitution d'un badge
     * Route liée : alertes.forcer-sortie (PATCH)
     */
    public function forcerSortie(Request $request, $id)
    {
        try {
            return DB::transaction(function () use ($id) {
                $visite = Visite::findOrFail($id);
                $now = now();
                
                // Si la visite est déjà terminée (cas du badge oublié)
                if ($visite->statut === 'terminee') {
                    $visite->update(['badge_restitue_at' => $now]);
                    $message = "Le badge a été marqué comme restitué.";
                } else {
                    // Clôture forcée (Sortie et Badge)
                    $visite->update([
                        'statut'            => 'terminee', // Statut exact en DB
                        'heure_sortie'      => $now,
                        'badge_restitue_at' => $now,
                    ]);
                    
                    // Fermeture automatique du rendez-vous lié si présent
                    if ($visite->rendez_vous_id) {
                        DB::table('rendez_vous')
                            ->where('id', $visite->rendez_vous_id)
                            ->update(['statut' => 'termine']);
                    }
                    $message = "Sortie forcée du visiteur effectuée avec succès.";
                }

                return redirect()->route('alertes.index')->with('success', $message);
            });
        } catch (\Exception $e) {
            Log::error("Erreur Forçage Sortie ID {$id} : " . $e->getMessage());
            return back()->with('error', "Impossible de forcer la sortie : " . $e->getMessage());
        }
    }

    /**
     * 3. Escalader au responsable
     * Route liée : alertes.escalader (POST)
     */
    public function escalader(Request $request, $id)
    {
        $request->validate([
            'commentaire' => 'required|string|max:500'
        ]);

        try {
            $visite = Visite::with('visiteur')->findOrFail($id);
            $nomVisiteur = $visite->visiteur->nom_complet ?? $visite->visiteur->nom ?? 'Inconnu';
            
            // Log d'alerte pour l'audit sécurité
            Log::warning("URGENCE SÉCURITÉ - Escalade pour : " . $nomVisiteur . ". Motif : " . $request->commentaire);

            // Ici, vous pourriez ajouter l'envoi d'un mail ou d'une notification SMS
            
            return back()->with('warning', 'Le protocole d\'escalade a été lancé auprès de la direction.');
        } catch (\Exception $e) {
            Log::error("Erreur Escalade : " . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'envoi de l\'alerte.');
        }
    }

    /**
     * 4. Calcul interne du niveau de risque du site
     */
    private function evaluerRisqueSite($nbRetards, $totalSurSite, $seuil)
    {
        if ($nbRetards > 5 || $totalSurSite > ($seuil + 10)) {
            return ['label' => 'CRITIQUE', 'class' => 'danger'];
        }
        
        if ($nbRetards > 0 || $totalSurSite >= $seuil) {
            return ['label' => 'VIGILANCE', 'class' => 'warning'];
        }

        return ['label' => 'SÉCURISÉ', 'class' => 'success'];
    }
}