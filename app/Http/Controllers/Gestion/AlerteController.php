<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Alerte;
use App\Models\Agent; 
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Exception;

class AlerteController extends Controller
{
    /**
     * 1. Affiche le formulaire de diffusion
     */
    public function showDiffuserForm()
    {
        $salles = Salle::orderBy('nom')->get();
        return view('Gestion.alertes.create', compact('salles'));
    }

    /**
     * 2. Affiche la liste des alertes avec statistiques
     */
    public function index()
    {
        // On récupère les alertes paginées (commence à 1 selon vos préférences)
        $alertes = Alerte::with(['salle'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistiques basées sur la colonne 'est_resolue'
        $stats = [
            'critiques' => Alerte::where('priorite', 'haute')->where('est_resolue', false)->count(),
            'warning'   => Alerte::where('priorite', 'normale')->where('est_resolue', false)->count(),
            'resolues'  => Alerte::where('est_resolue', true)->whereDate('updated_at', now())->count(),
        ];

        return view('Gestion.alertes.index', compact('alertes', 'stats'));
    }

    /**
     * 3. Traite la diffusion (Traduction des erreurs incluse)
     */
    public function envoyerNotification(Request $request)
    {
        // CORRECTION : Ajout des messages personnalisés pour éviter "validation.min.string"
        $validated = $request->validate([
            'nature_intervention' => 'required|string',
            'perimetre_concerne'  => 'nullable|string',
            'objet_message'       => 'required|string|min:5|max:150',
            'details'             => 'required|string|min:5',
            'notifier_email'      => 'nullable', 
        ], [
            'nature_intervention.required' => 'La nature de l\'intervention est obligatoire.',
            'objet_message.required'       => 'L\'objet du message est requis.',
            'objet_message.min'            => 'L\'objet doit contenir au moins 5 caractères.',
            'details.required'             => 'Les détails et instructions sont obligatoires.',
            'details.min'                  => 'Les détails doivent être plus explicites (minimum 5 caractères).',
        ]);

        DB::beginTransaction();

        try {
            // Détermination de la priorité automatique
            $priorite = (str_contains(strtolower($validated['nature_intervention']), 'danger')) ? 'haute' : 'normale';

            // ÉTAPE 1 : Création de l'alerte
            $alerte = Alerte::create([
                'message'      => $validated['objet_message'] . " - " . $validated['details'],
                'type'         => $validated['nature_intervention'],
                'priorite'     => $priorite,
                'statut'       => 'actif', 
                'est_resolue'  => false,
                'visite_id'    => null, 
                'created_at'   => now(),
            ]);

            DB::commit(); 

            // ÉTAPE 2 : Envoi aux agents (Même hors horaires car c'est une alerte de vigilance)
            if ($request->has('notifier_email')) {
                try {
                    $emails = Agent::whereNotNull('email')->pluck('email')->toArray();

                    if (!empty($emails)) {
                        $detailsData = [
                            'sujet'   => $validated['objet_message'],
                            'message' => $validated['details'],
                            'nature'  => $validated['nature_intervention'],
                            'zone'    => $validated['perimetre_concerne'] ?? 'Ensemble du bâtiment',
                        ];

                        // Utilisation du template spécifié [cite: 2026-02-09]
                        Mail::send('emails.rendez_vous_notification', $detailsData, function($m) use ($emails, $validated) {
                            $m->to($emails)->subject('⚠️ VIGILANCE FCPB : ' . $validated['objet_message']);
                        });
                    }
                } catch (Exception $mailError) {
                    Log::error("Échec Gmail FCPB : " . $mailError->getMessage());
                    // On ne bloque pas l'utilisateur si seul l'email échoue
                }
            }

            return redirect()->route('alertes.index')->with('success', 'La vigilance a été publiée sur le tableau de bord.');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Erreur Critique Alerte : " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur système : ' . $e->getMessage());
        }
    }

    /**
     * 4. Résolution d'incident
     */
    public function resoudre($id)
    {
        $alerte = Alerte::findOrFail($id);
        $alerte->update([
            'est_resolue' => true,
            'statut'      => 'resolu'
        ]);
        return back()->with('success', 'Incident archivé comme résolu.');
    }
}