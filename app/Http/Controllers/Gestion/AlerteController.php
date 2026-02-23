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
use Carbon\Carbon;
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
     * Note : La numérotation commence à 1 dans la vue via $loop->iteration
     */
    public function index()
    {
        $alertes = Alerte::with(['salle'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'critiques' => Alerte::where('priorite', 'haute')->where('est_resolue', false)->count(),
            'warning'   => Alerte::where('priorite', 'normale')->where('est_resolue', false)->count(),
            'resolues'  => Alerte::where('est_resolue', true)->whereDate('updated_at', Carbon::today())->count(),
        ];

        return view('Gestion.alertes.index', compact('alertes', 'stats'));
    }

    /**
     * 3. Traite la diffusion (Respect strict des horaires de travail [2026-02-09])
     */
    public function envoyerNotification(Request $request)
    {
        // --- VÉRIFICATION DES HORAIRES DE TRAVAIL ---
        $now = Carbon::now();
        $heure = $now->format('H:i');
        $jour = $now->dayOfWeek; // 0 (dimanche) à 6 (samedi)

        // Contraintes : Pas de service entre 12h30-13h30, 16h00-08h00, et weekends
        $estPauseDej = ($heure >= '12:30' && $heure <= '13:30');
        $estHorsService = ($heure >= '16:00' || $heure < '08:00');
        $estWeekend = ($jour == Carbon::SATURDAY || $jour == Carbon::SUNDAY);

        // Bloquer si hors horaires, sauf si "force_urgence" est coché
        if (($estPauseDej || $estHorsService || $estWeekend) && !$request->has('force_urgence')) {
            return back()->withInput()->with('error', 'Le personnel est actuellement hors service (Pause, fin de journée ou weekend). Seules les alertes avec "Urgence Critique" forcée peuvent être diffusées.');
        }

        $validated = $request->validate([
            'nature_intervention' => 'required|string',
            'perimetre_concerne'  => 'nullable|string',
            'objet_message'       => 'required|string|min:5|max:150',
            'details'             => 'required|string|min:5',
            'notifier_email'      => 'nullable', 
        ], [
            'nature_intervention.required' => 'La nature de l\'intervention est obligatoire.',
            'objet_message.required'       => 'L\'objet du message est requis.',
            'details.required'             => 'Les détails sont obligatoires.',
        ]);

        DB::beginTransaction();

        try {
            // Détermination de la priorité
            $priorite = str_contains(strtolower($validated['nature_intervention']), 'danger') || $request->has('force_urgence') ? 'haute' : 'normale';

            $alerte = Alerte::create([
                'message'      => $validated['objet_message'] . " - " . $validated['details'],
                'type'         => $validated['nature_intervention'],
                'priorite'     => $priorite,
                'statut'       => 'actif', 
                'est_resolue'  => false,
            ]);

            DB::commit(); 

            // ÉTAPE 2 : Envoi via le template spécifique [Confirmé par Photo]
            if ($request->has('notifier_email')) {
                try {
                    $emails = Agent::whereNotNull('email')->pluck('email')->toArray();

                    if (!empty($emails)) {
                        $detailsData = [
                            'sujet'   => $validated['objet_message'],
                            'message' => $validated['details'],
                            'nature'  => $validated['nature_intervention'],
                            'zone'    => $validated['perimetre_concerne'] ?? 'Ensemble du bâtiment',
                            'date'    => $now->format('d/m/Y H:i'),
                        ];

                        // Chemin exact vers votre fichier : resources/views/gestion/notifications/action_reussie.blade.php
                        Mail::send('gestion.notifications.action_reussie', $detailsData, function($m) use ($emails, $validated) {
                            $m->to($emails)->subject('⚠️ ALERTE SÉCURITÉ : ' . $validated['objet_message']);
                        });
                    }
                } catch (Exception $mailError) {
                    Log::error("Échec Envoi Mail Alerte : " . $mailError->getMessage());
                    // On ne bloque pas la transaction si seul le mail échoue
                }
            }

            return redirect()->route('alertes.index')->with('success', 'L\'alerte a été diffusée avec succès.');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Erreur Critique AlerteController : " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur lors de la diffusion : ' . $e->getMessage());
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
            'statut'      => 'resolu',
            'updated_at'  => now()
        ]);
        
        return back()->with('success', 'L\'incident a été marqué comme résolu et archivé.');
    }
}