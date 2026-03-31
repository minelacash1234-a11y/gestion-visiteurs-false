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
        $agentSearch = $request->get('agent_id'); 

        $query = Evaluation::with(['visite.visiteur', 'agent']);

        if ($agentSearch) {
            $query->where('agent_id', $agentSearch);
        }

        $evaluations = $query->orderBy('created_at', 'desc')->paginate(15);

        $statsData = Evaluation::when($agentSearch, function ($q) use ($agentSearch) {
                return $q->where('agent_id', $agentSearch);
            })
            ->selectRaw('AVG(accueil) as avg_accueil, AVG(rapidite) as avg_rapidite, AVG(satisfaction_globale) as avg_satisfaction, COUNT(*) as total_avis')
            ->first();

        $stats = [
            'avg_accueil'      => round($statsData->avg_accueil ?? 0, 1),
            'avg_rapidite'     => round($statsData->avg_rapidite ?? 0, 1),
            'avg_satisfaction' => round($statsData->avg_satisfaction ?? 0, 1),
            'total_avis'       => $statsData->total_avis ?? 0
        ];

        // On récupère les agents via User ou via ton modèle Agent selon ta structure
        $agents = User::whereHas('visitesAsAgent')->orderBy('nom_complet', 'asc')->get();

        return view('evaluations.index', compact('evaluations', 'stats', 'agents'));
    }

    /**
     * 2. Formulaire d'évaluation (Interface Visiteur).
     */
    public function create(Request $request)
    {
        $visiteId = $request->visite_id; 
        
        if (!$visiteId) {
            return redirect()->route('visites.index')->with('error', 'Référence de visite manquante.');
        }

        $visite = Visite::with(['visiteur', 'agent'])->findOrFail($visiteId);

        if (Evaluation::where('visite_id', $visiteId)->exists()) {
            return redirect()->route('evaluations.index')->with('info', 'Cette visite a déjà été évaluée.');
        }

        return view('evaluations.create', compact('visite'));
    }

    /**
     * 3. Enregistrement et déclenchement des Notifications FCPB.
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
            $visite = Visite::findOrFail($validated['visite_id']);
            
            $evaluation = null;

            DB::transaction(function () use ($validated, $visite, &$evaluation) {
                $evaluation = Evaluation::create([
                    'visite_id'            => $validated['visite_id'],
                    'agent_id'             => $visite->agent_id, 
                    'accueil'              => $validated['accueil'],
                    'rapidite'             => $validated['rapidite'],
                    'satisfaction_globale' => $validated['satisfaction_globale'],
                    'commentaire'          => $validated['commentaire'] ?? 'RAS',
                ]);
            });

            if ($evaluation) {
                $this->gererEnvoiNotifications($visite, $evaluation);
            }

            return redirect()->route('evaluations.index')->with('success', 'Merci ! Votre avis a été enregistré.');

        } catch (\Exception $e) {
            Log::error("Erreur critique FCPB - Store Évaluation : " . $e->getMessage());
            return back()->withInput()->with('error', "Une erreur technique est survenue.");
        }
    }

    /**
     * Gère l'envoi des notifications (Agent systématique + Admin si note <= 2).
     */
    private function gererEnvoiNotifications($visite, $evaluation)
    {
        try {
            // 1. RÉCUPÉRATION DE L'EMAIL DE L'AGENT
            // On récupère l'email directement depuis l'agent lié à la visite
            // Peu importe qu'il soit un User ou juste un Agent du répertoire
            $emailAgent = $visite->agent->email ?? null;

            // 2. ENVOI SYSTÉMATIQUE À L'AGENT (Peu importe la note)
            if ($emailAgent) {
                Notification::route('mail', $emailAgent)
                    ->notify(new AlerteSatisfactionBasse($visite, $evaluation));
                
                Log::info("Notification envoyée à l'agent : " . $emailAgent);
            }

            // 3. ENVOI À L'ADMINISTRATEUR (Seulement si note <= 2)
            if ($evaluation->satisfaction_globale <= 2) {
                $admins = User::where('role', 'admin')
                              ->where(DB::raw('LOWER(status)'), 'actif')
                              ->get();
                
                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new AlerteSatisfactionBasse($visite, $evaluation));
                    Log::info("Alerte satisfaction basse envoyée aux administrateurs.");
                }
            }
        } catch (\Exception $e) {
            Log::warning("Avis enregistré mais échec des notifications : " . $e->getMessage());
        }
    }

    /**
     * 4. Suppression sécurisée.
     */
    public function destroy($id): RedirectResponse
    {
        try {
            $evaluation = Evaluation::findOrFail($id);
            $evaluation->delete();
            return redirect()->route('evaluations.index')->with('success', "L'évaluation a été retirée.");
        } catch (\Exception $e) {
            return back()->with('error', "Impossible de supprimer cette donnée.");
        }
    }
}