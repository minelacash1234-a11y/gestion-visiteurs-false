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
     * 1. Liste des alertes (Index)
     */
    public function index()
    {
        $alertes = Alerte::with(['salle', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'critiques' => Alerte::where('priorite', 'haute')->where('est_resolue', false)->count(),
            'warning'   => Alerte::where('priorite', 'normale')->where('est_resolue', false)->count(),
            'resolues'  => Alerte::where('est_resolue', true)->whereDate('updated_at', Carbon::today())->count(),
        ];

        return view('gestion.alertes.index', compact('alertes', 'stats'));
    }

    /**
     * 2. Formulaire de création (Diffuser)
     */
    public function create()
    {
        $salles = Salle::orderBy('nom')->get();
        return view('gestion.alertes.create', compact('salles'));
    }

    /**
     * 3. Enregistrement (Store)
     */
    public function store(Request $request)
    {
        // --- GESTION DES HORAIRES (Ouagadougou) ---
        $now = Carbon::now('Africa/Ouagadougou');
        $heureMinutes = $now->format('H:i');
        $jourSemaine = $now->dayOfWeek; 

        $estPauseDej = ($heureMinutes >= '12:30' && $heureMinutes <= '13:30');
        $estHorsService = ($heureMinutes >= '16:00' || $heureMinutes < '08:00');
        $estWeekend = ($jourSemaine == Carbon::SATURDAY || $jourSemaine == Carbon::SUNDAY);

        // Vérification des restrictions horaires sauf si urgence forcée
        if (($estPauseDej || $estHorsService || $estWeekend) && !$request->has('force_urgence')) {
            return back()->withInput()->with('error', 'Le personnel est actuellement hors service. Cochez "Urgence Critique" pour forcer la diffusion.');
        }

        $validated = $request->validate([
            'nature_intervention' => 'required|string',
            'perimetre_concerne'  => 'nullable', 
            'objet_message'       => 'required|string|min:2|max:150',
            'details'             => 'required|string|min:2',
            'notifier_email'      => 'nullable', 
        ]);

        DB::beginTransaction();

        try {
            // Détermination de la priorité (Condition unique pour éviter les incohérences de couleur)
            $estDanger = str_contains(strtolower($validated['nature_intervention']), 'danger');
            $priorite = ($estDanger || $request->has('force_urgence')) ? 'haute' : 'normale';

            $alerte = Alerte::create([
                'titre'       => $validated['objet_message'],
                'message'     => $validated['details'],
                'type'        => $validated['nature_intervention'],
                'priorite'    => $priorite,
                'statut'      => 'actif', 
                'est_resolue' => false,
                'user_id'     => auth()->id(),
                'salle_id'    => ($validated['perimetre_concerne'] !== 'global' && $validated['perimetre_concerne'] !== null) ? $validated['perimetre_concerne'] : null, 
            ]);

            DB::commit(); 

            // --- ENVOI EMAIL ---
            if ($request->has('notifier_email')) {
                $this->notifierAgentsParEmail($alerte, $now);
            }

            // Redirection sans le message "success" si vous l'avez supprimé de la vue
            return redirect()->route('alertes.index');

        } catch (Exception $e) {
            DB::rollBack();
            Log::error("Erreur AlerteController@store : " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur système : ' . $e->getMessage());
        }
    }

    /**
     * 4. Détails de l'alerte (Show)
     */
    public function show($id)
    {
        $alerte = Alerte::with(['salle', 'user'])->findOrFail($id);
        return view('gestion.alertes.show', compact('alerte'));
    }

    /**
     * 5. Formulaire de modification (Edit)
     */
    public function edit($id)
    {
        $alerte = Alerte::findOrFail($id);
        $salles = Salle::orderBy('nom')->get();
        return view('gestion.alertes.edit', compact('alerte', 'salles'));
    }

    /**
     * 6. Mise à jour (Update)
     */
    public function update(Request $request, $id)
    {
        $alerte = Alerte::findOrFail($id);
        
        $validated = $request->validate([
            'nature_intervention' => 'required',
            'objet_message'       => 'required|string|max:150',
            'details'             => 'required|string',
            'perimetre_concerne'  => 'nullable'
        ]);

        $alerte->update([
            'titre'    => $validated['objet_message'],
            'message'  => $validated['details'],
            'type'     => $validated['nature_intervention'],
            'salle_id' => ($validated['perimetre_concerne'] !== 'global') ? $validated['perimetre_concerne'] : null,
        ]);

        return redirect()->route('alertes.index');
    }

    /**
     * 7. Résolution d'incident
     */
    public function resoudre($id)
    {
        $alerte = Alerte::findOrFail($id);
        $alerte->update([
            'est_resolue' => true,
            'statut'      => 'resolu'
        ]);
        
        return back();
    }

    /**
     * 8. Suppression (Destroy)
     */
    public function destroy($id)
    {
        $alerte = Alerte::findOrFail($id);
        $alerte->delete();
        return redirect()->route('alertes.index');
    }

    /**
     * Méthode privée pour l'envoi d'emails
     */
    private function notifierAgentsParEmail($alerte, $now)
    {
        try {
            $emails = Agent::whereNotNull('email')->pluck('email')->toArray();
            if (empty($emails)) return;

            $nomSalle = $alerte->salle ? $alerte->salle->nom : 'Ensemble du bâtiment';

            $data = [
                'sujet'   => $alerte->titre,
                'message' => $alerte->message,
                'nature'  => $alerte->type,
                'zone'    => $nomSalle,
                'date'    => $now->format('d/m/Y H:i'),
            ];

            Mail::send('gestion.notifications.rendez_vous_notification', $data, function($m) use ($emails, $alerte) {
                $m->to($emails)->subject('⚠️ ALERTE FCPB : ' . $alerte->titre);
            });
        } catch (Exception $e) {
            Log::error("Échec Mail Alerte : " . $e->getMessage());
        }
    }
}