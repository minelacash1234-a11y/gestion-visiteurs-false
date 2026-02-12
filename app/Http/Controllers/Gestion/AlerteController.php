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
        // On récupère les alertes paginées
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
     * 3. Traite la diffusion (24h/24, 7j/7)
     */
    public function envoyerNotification(Request $request)
    {
        $validated = $request->validate([
            'nature_intervention' => 'required|string',
            'perimetre_concerne'  => 'nullable|string',
            'objet_message'       => 'required|string|min:5|max:150',
            'details'             => 'required|string|min:5',
            'notifier_email'      => 'nullable', 
        ]);

        DB::beginTransaction();

        try {
            // Détermination de la priorité automatique
            $priorite = (str_contains(strtolower($validated['nature_intervention']), 'danger')) ? 'haute' : 'normale';

            // ÉTAPE 1 : Création de l'alerte
            // Correction SQL : Ajout de visite_id => null pour éviter l'erreur 1364 [cite: 2026-02-09]
            $alerte = Alerte::create([
                'message'      => $validated['objet_message'] . " - " . $validated['details'],
                'type'         => $validated['nature_intervention'],
                'priorite'     => $priorite,
                'statut'       => 'actif', 
                'est_resolue'  => false,
                'visite_id'    => null, // Champ rendu nullable par migration
                'created_at'   => now(),
            ]);

            DB::commit(); 

            // ÉTAPE 2 : Envoi aux agents (Ignorer les pauses de 12h30-13h30) [cite: 2026-02-09]
            if ($request->has('notifier_email')) {
                try {
                    $emails = Agent::whereNotNull('email')->pluck('email')->toArray();

                    if (!empty($emails)) {
                        $details = [
                            'sujet'   => $validated['objet_message'],
                            'message' => $validated['details'],
                            'nature'  => $validated['nature_intervention'],
                            'zone'    => $validated['perimetre_concerne'] ?? 'Ensemble du bâtiment',
                        ];

                        // Utilisation du template spécifié [cite: 2026-02-09]
                        Mail::send('emails.rendez_vous_notification', $details, function($m) use ($emails, $validated) {
                            $m->to($emails)->subject('⚠️ NOTIFICATION FCPB : ' . $validated['objet_message']);
                        });
                    }
                } catch (Exception $mailError) {
                    Log::error("Échec Gmail FCPB : " . $mailError->getMessage());
                    return redirect()->route('alertes.index')
                        ->with('success', 'La vigilance est publiée sur le tableau de bord.')
                        ->with('warning', 'Note : Problème de connexion mail, mais l\'alerte est enregistrée.');
                }
            }

            return redirect()->route('alertes.index')->with('success', 'La vigilance a été publiée et envoyée aux agents.');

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