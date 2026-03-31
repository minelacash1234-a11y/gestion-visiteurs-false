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
        // Récupération des salles pour le périmètre
        $salles = Salle::orderBy('nom')->get();
        return view('Gestion.alertes.create', compact('salles'));
    }

    /**
     * 2. Affiche la liste des alertes avec statistiques
     */
    public function index()
    {
        // Chargement eager loading pour la performance
        $alertes = Alerte::with(['salle', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistiques pour le tableau de bord des alertes
        $stats = [
            'critiques' => Alerte::where('priorite', 'haute')->where('est_resolue', false)->count(),
            'warning'   => Alerte::where('priorite', 'normale')->where('est_resolue', false)->count(),
            'resolues'  => Alerte::where('est_resolue', true)->whereDate('updated_at', Carbon::today())->count(),
        ];

        return view('Gestion.alertes.index', compact('alertes', 'stats'));
    }

    /**
     * 3. Traite la diffusion (Respect strict des horaires)
     */
    public function envoyerNotification(Request $request)
    {
        // --- GESTION DES HORAIRES (Fuseau horaire de Ouagadougou) ---
        $now = Carbon::now('Africa/Ouagadougou');
        $heureMinutes = $now->format('H:i');
        $jourSemaine = $now->dayOfWeek; 

        // Définition des périodes d'absence
        $estPauseDej = ($heureMinutes >= '12:30' && $heureMinutes <= '13:30');
        $estHorsService = ($heureMinutes >= '16:00' || $heureMinutes < '08:00');
        $estWeekend = ($jourSemaine == Carbon::SATURDAY || $jourSemaine == Carbon::SUNDAY);

        // Blocage si hors service sans forçage
        if (($estPauseDej || $estHorsService || $estWeekend) && !$request->has('force_urgence')) {
            return back()->withInput()->with('error', 'Le personnel est actuellement hors service. Cochez "Urgence Critique" pour forcer la diffusion.');
        }

        // --- VALIDATION ---
        $validated = $request->validate([
            'nature_intervention' => 'required|string',
            'perimetre_concerne'  => 'nullable', 
            'objet_message'       => 'required|string|min:2|max:150',
            'details'             => 'required|string|min:2',
            'notifier_email'      => 'nullable', 
        ], [
            'nature_intervention.required' => 'La nature de l\'intervention est obligatoire.',
            'objet_message.required'       => 'L\'objet du message est requis.',
            'details.required'             => 'Les détails sont obligatoires.',
        ]);

        DB::beginTransaction();

        try {
            // Détermination automatique de la priorité
            $priorite = str_contains(strtolower($validated['nature_intervention']), 'danger') || $request->has('force_urgence') ? 'haute' : 'normale';

            // Création de l'enregistrement
            $alerte = Alerte::create([
                'titre'       => $validated['objet_message'],
                'message'     => $validated['details'],
                'type'        => $validated['nature_intervention'],
                'priorite'    => $priorite,
                'statut'      => 'actif', 
                'est_resolue' => false,
                'user_id'     => auth()->id(), // Identification de l'auteur
                'salle_id'    => ($validated['perimetre_concerne'] !== 'global') ? $validated['perimetre_concerne'] : null, 
            ]);

            DB::commit(); 

            // --- ENVOI EMAIL ---
            if ($request->has('notifier_email')) {
                try {
                    $emails = Agent::whereNotNull('email')->pluck('email')->toArray();

                    if (!empty($emails)) {
                        // Récupération propre du nom du périmètre
                        $nomSalle = 'Ensemble du bâtiment';
                        if ($alerte->salle_id) {
                            $salleObj = Salle::find($alerte->salle_id);
                            $nomSalle = $salleObj ? $salleObj->nom : 'Zone inconnue';
                        }

                        $detailsData = [
                            'sujet'   => $validated['objet_message'],
                            'message' => $validated['details'],
                            'nature'  => $validated['nature_intervention'],
                            'zone'    => $nomSalle,
                            'date'    => $now->format('d/m/Y H:i'),
                        ];

                        // Utilisation du template spécifique
                        Mail::send('Gestion.notifications.rendez_vous_notification', $detailsData, function($m) use ($emails, $validated) {
                            $m->to($emails)->subject('⚠️ ALERTE FCPB : ' . $validated['objet_message']);
                        });
                    }
                } catch (Exception $mailError) {
                    Log::error("Échec Mail Alerte : " . $mailError->getMessage());
                    session()->flash('warning', 'Alerte enregistrée, mais échec de la notification par email.');
                }
            }

            return redirect()->route('alertes.index')->with('success', 'L\'alerte a été diffusée et enregistrée avec succès.');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Erreur fatale AlerteController : " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur système lors de la diffusion : ' . $e->getMessage());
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
        
        return back()->with('success', 'L\'incident a été marqué comme résolu.');
    }
}