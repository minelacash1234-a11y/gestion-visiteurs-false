<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Visite;
use App\Models\User;
use App\Notifications\AlerteSatisfactionBasse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EvaluationController extends Controller
{
    /**
     * 1. Liste des évaluations avec statistiques filtrables.
     */
    public function index(Request $request): View
    {
        $agentId = $request->get('agent_id'); 

        $query = Evaluation::with(['visite.visiteur', 'agent']);

        if ($agentId) {
            $query->where('agent_id', $agentId);
        }

        $evaluations = $query->latest()->paginate(15);

        // Statistiques globales ou filtrées via une seule requête optimisée
        $statsData = Evaluation::when($agentId, fn($q) => $q->where('agent_id', $agentId))
            ->selectRaw('
                AVG(accueil) as avg_accueil, 
                AVG(rapidite) as avg_rapidite, 
                AVG(satisfaction_globale) as avg_satisfaction, 
                COUNT(*) as total_avis
            ')
            ->first();

        $stats = [
            'avg_accueil'      => round($statsData->avg_accueil ?? 0, 1),
            'avg_rapidite'     => round($statsData->avg_rapidite ?? 0, 1),
            'avg_satisfaction' => round($statsData->avg_satisfaction ?? 0, 1),
            'total_avis'       => $statsData->total_avis ?? 0
        ];

        /** * CORRECTION : Utilisation de 'name' conformément à la structure actuelle.
         * On ne récupère que les utilisateurs ayant le rôle 'agent' pour le filtre.
         */
        $agents = User::where('role', 'agent')
            ->whereHas('visitesAsAgent')
            ->orderBy('name', 'asc')
            ->get();

        return view('evaluations.index', compact('evaluations', 'stats', 'agents'));
    }

    /**
     * 2. Formulaire d'évaluation (Interface Visiteur).
     */
    public function create(Request $request)
    {
        $visiteId = $request->query('visite_id'); 
        
        if (!$visiteId) {
            return redirect()->route('visites.index')->with('error', 'Référence de visite manquante.');
        }

        $visite = Visite::with(['visiteur', 'agent'])->findOrFail($visiteId);

        // Sécurité : Éviter les doublons d'évaluation
        if (Evaluation::where('visite_id', $visiteId)->exists()) {
            return redirect()->route('visites.index')->with('info', 'Cette visite a déjà été évaluée.');
        }

        return view('evaluations.create', compact('visite'));
    }

    /**
     * 3. Enregistrement et déclenchement des Notifications.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visite_id'            => 'required|exists:visites,id',
            'accueil'              => 'required|integer|min:1|max:5',
            'rapidite'             => 'required|integer|min:1|max:5',
            'satisfaction_globale' => 'required|integer|min:1|max:5',
            'commentaire'          => 'nullable|string|max:1000',
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $visite = Visite::findOrFail($validated['visite_id']);
                
                // On lie l'évaluation à l'agent qui a effectué la visite
                $evaluation = Evaluation::create([
                    'visite_id'            => $validated['visite_id'],
                    'agent_id'             => $visite->agent_id, 
                    'accueil'              => $validated['accueil'],
                    'rapidite'             => $validated['rapidite'],
                    'satisfaction_globale' => $validated['satisfaction_globale'],
                    'commentaire'          => $validated['commentaire'] ?? 'RAS',
                ]);

                // Déclenchement des notifications après création réussie
                $this->gererEnvoiNotifications($visite, $evaluation);

                return redirect()->route('evaluations.index')->with('success', 'Merci ! Votre avis a été enregistré.');
            });

        } catch (\Exception $e) {
            Log::error("Erreur FCPB - Store Evaluation : " . $e->getMessage());
            return back()->withInput()->with('error', "Une erreur technique est survenue.");
        }
    }

    /**
     * Gère l'envoi des notifications de manière sécurisée.
     */
    private function gererEnvoiNotifications(Visite $visite, Evaluation $evaluation): void
    {
        try {
            // 1. Notification à l'agent concerné s'il a un email
            $agent = $visite->agent;
            if ($agent && $agent->email) {
                // Utilisation d'une notification générique ou spécifique
                $agent->notify(new AlerteSatisfactionBasse($visite, $evaluation));
            }

            // 2. Alerte Admin immédiate si la note est critique (<= 2)
            if ($evaluation->satisfaction_globale <= 2) {
                $admins = User::where('role', 'admin')
                              ->where('status', 'actif') 
                              ->get();
                
                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new AlerteSatisfactionBasse($visite, $evaluation));
                }
            }
        } catch (\Exception $e) {
            // On log l'erreur mais on ne bloque pas l'utilisateur
            Log::warning("Avis enregistré mais échec partiel des notifications : " . $e->getMessage());
        }
    }

    /**
     * 4. Suppression.
     */
    public function destroy($id): RedirectResponse
    {
        try {
            $evaluation = Evaluation::findOrFail($id);
            $evaluation->delete();
            return redirect()->route('evaluations.index')->with('success', "L'évaluation a été supprimée.");
        } catch (\Exception $e) {
            return back()->with('error', "Impossible de supprimer cette donnée.");
        }
    }
}