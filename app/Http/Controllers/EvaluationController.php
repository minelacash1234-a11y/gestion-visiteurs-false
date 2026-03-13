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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class EvaluationController extends Controller
{
    /**
     * Liste des évaluations avec statistiques filtrables.
     */
    public function index(Request $request): View
    {
        // Nettoyage de l'ID agent pour éviter les conflits de type
        $agentId = $request->filled('agent_id') ? $request->get('agent_id') : null;

        // 1. Requête principale avec chargement des relations
        // Utilisation de when() pour rendre le code plus propre
        $query = Evaluation::with(['visite.visiteur', 'agent'])
            ->when($agentId, function ($q) use ($agentId) {
                return $q->where('agent_id', $agentId);
            });

        $evaluations = $query->orderBy('created_at', 'desc')->paginate(15);

        // 2. Statistiques (Calculées sur la base de la requête filtrée ou non)
        // On clone la requête pour ne pas interférer avec la pagination
        $statsData = Evaluation::when($agentId, function ($q) use ($agentId) {
                return $q->where('agent_id', $agentId);
            })
            ->selectRaw('
                AVG(accueil) as avg_accueil, 
                AVG(rapidite) as avg_rapidite, 
                AVG(satisfaction_globale) as avg_satisfaction,
                COUNT(*) as total_avis
            ')->first();

        $stats = [
            'avg_accueil'      => round($statsData->avg_accueil ?? 0, 1),
            'avg_rapidite'     => round($statsData->avg_rapidite ?? 0, 1),
            'avg_satisfaction' => round($statsData->avg_satisfaction ?? 0, 1),
            'total_avis'       => $statsData->total_avis ?? 0
        ];

        // On récupère uniquement les utilisateurs qui sont des agents pour la liste de recherche
        $agents = User::orderBy('name', 'asc')->get();

        return view('evaluations.index', compact('evaluations', 'stats', 'agents'));
    }

    /**
     * Formulaire d'évaluation.
     */
    public function create(Request $request)
    {
        $visiteId = $request->visite_id; 
        
        if (!$visiteId) {
            return redirect()->route('visites.index')->with('error', 'Référence de visite manquante.');
        }

        $visite = Visite::with('visiteur')->findOrFail($visiteId);

        // Validation du statut : On gère les variations de texte
        $statutValide = ['termine', 'terminee', 'sorti', 'cloture'];
        if (!in_array(strtolower($visite->statut), $statutValide)) {
            return redirect()->route('visites.index')
                ->with('warning', 'La visite doit être terminée ou le visiteur sorti avant l\'évaluation.');
        }

        // Vérifier si déjà évalué
        if (Evaluation::where('visite_id', $visiteId)->exists()) {
            return redirect()->route('evaluations.index')->with('info', 'Cette visite a déjà été évaluée.');
        }

        return view('evaluations.create', compact('visite'));
    }

    /**
     * Enregistrement sécurisé.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'visite_id'            => 'required|exists:visites,id',
            'accueil'              => 'required|integer|min:1|max:5',
            'rapidite'             => 'required|integer|min:1|max:5',
            'satisfaction_globale' => 'required|integer|min:1|max:5',
            'commentaire'          => 'nullable|string|max:1000',
        ]);

        try {
            return DB::transaction(function () use ($validated, $request) {
                $visite = Visite::findOrFail($validated['visite_id']);
                
                // Double vérification anti-doublon
                if (Evaluation::where('visite_id', $visite->id)->exists()) {
                    throw new \Exception("Cette visite a déjà été évaluée.");
                }

                // Récupération de l'agent lié à la visite
                // Note : Vérifiez bien si votre colonne dans 'visites' est user_id ou agent_id
                $agentId = $visite->user_id ?? $visite->agent_id;

                if (!$agentId) {
                    Log::critical("Aucun agent trouvé pour la visite ID: {$visite->id}");
                    throw new \Exception("Impossible d'identifier l'agent ayant effectué cette visite.");
                }

                $evaluation = Evaluation::create([
                    'visite_id'            => $validated['visite_id'],
                    'agent_id'             => $agentId,
                    'accueil'              => $validated['accueil'],
                    'rapidite'             => $validated['rapidite'],
                    'satisfaction_globale' => $validated['satisfaction_globale'],
                    'commentaire'          => $validated['commentaire'] ?? 'RAS',
                ]);

                // Notification si score faible (<= 2)
                if ($validated['satisfaction_globale'] <= 2) {
                    $this->notifierAlerteSatisfaction($visite, $evaluation);
                }

                $message = 'Merci ! Votre évaluation a été enregistrée avec succès.';

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'status' => 'success',
                        'message' => $message,
                        'redirect' => route('evaluations.index')
                    ]);
                }

                return redirect()->route('evaluations.index')->with('success', $message);
            });

        } catch (\Exception $e) {
            Log::error("Erreur Évaluation : " . $e->getMessage());
            $errorMessage = $e->getMessage();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $errorMessage], 422);
            }

            return back()->withInput()->with('error', $errorMessage);
        }
    }

    /**
     * Notification des administrateurs.
     */
    private function notifierAlerteSatisfaction($visite, $evaluation)
    {
        try {
            // Ajustez le filtre selon votre système de rôles
            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new AlerteSatisfactionBasse($visite, $evaluation));
            }
        } catch (\Exception $e) {
            Log::error("Échec envoi notification satisfaction : " . $e->getMessage());
        }
    }

    public function export()
    {
        return back()->with('info', 'L\'exportation Excel sera disponible dans la prochaine mise à jour.');
    }
}