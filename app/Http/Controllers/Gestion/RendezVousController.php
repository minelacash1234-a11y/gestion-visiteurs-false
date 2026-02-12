<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{RendezVous, Visite, Visiteur, Agent, Badge};
use App\Mail\{NotificationRendezVous, DecisionAgentNotification};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\{DB, Mail, Log, Storage, URL};
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Twilio\Rest\Client as TwilioClient;

/**
 * Gestionnaire des Rendez-vous - FCPB
 */
class RendezVousController extends Controller
{
    /**
     * 1. LISTE DES RENDEZ-VOUS
     */
    public function index(Request $request)
    {
        $badgesDisponibles = Badge::where('statut', 'disponible')->get();
        $query = RendezVous::with(['visiteur', 'agent']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('visiteur', function($sq) use ($search) {
                    $sq->where('nom', 'like', "%{$search}%")
                       ->orWhere('prenom', 'like', "%{$search}%");
                })->orWhere('nom_hote', 'like', "%{$search}%")
                  ->orWhere('objet', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date')) $query->whereDate('date_rendez_vous', $request->date);
        if ($request->filled('statut')) $query->where('statut', $request->statut);

        $stats = [
            'total'        => (clone $query)->count(),
            'en_attente'   => (clone $query)->where('statut', 'en_attente')->count(),
            'confirmes'    => (clone $query)->where('statut', 'confirme')->count(),
            'reprogrammes' => (clone $query)->where('statut', 'reprogramme')->count(),
            'refuses'      => (clone $query)->where('statut', 'refuse')->count(),
            'en_cours'     => (clone $query)->where('statut', 'en_cours')->count(),
        ];

        $rendezVous = $query->orderBy('date_rendez_vous', 'desc')
                            ->orderBy('heure_debut', 'asc')
                            ->paginate(15)
                            ->withQueryString();

        return view('rendez_vous.index', compact('rendezVous', 'stats', 'badgesDisponibles'));
    }

    /**
     * 2. DÉTAILS DU RENDEZ-VOUS
     */
    public function show($id)
    {
        $rdv = RendezVous::with(['visiteur', 'agent', 'badge'])->findOrFail($id);
        return request()->wantsJson() ? response()->json($rdv) : view('rendez_vous.show', compact('rdv'));
    }

    /**
     * 3. ENREGISTREMENT D'UNE DEMANDE
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'visiteur_id'      => 'required|exists:visiteurs,id',
            'agent_id'         => 'required|exists:agents,id',
            'objet'            => 'required|string|max:255',
            'date_rendez_vous' => [
                'required', 'date', 'after_or_equal:today',
                function ($attribute, $value, $fail) {
                    if (Carbon::parse($value)->isWeekend()) {
                        $fail("L'établissement est fermé les samedis et dimanches.");
                    }
                },
            ], 
            'heure_debut'      => [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value >= '12:30' && $value < '13:30') $fail("Pas de rendez-vous entre 12h30 et 13h30.");
                    if ($value < '08:00' || $value >= '16:00') $fail("L'agence est fermée entre 16h00 et 08h00.");
                },
            ],
            'priorite' => 'required|in:Basse,Normale,Urgente,Très urgente',
        ]);

        try {
            $rdv = DB::transaction(function () use ($validated, $request) {
                $agent = Agent::findOrFail($validated['agent_id']);
                return RendezVous::create(array_merge($validated, [
                    'nom_hote'   => $agent->nom_complet ?? $agent->nom, 
                    'email_hote' => $agent->email,
                    'statut'     => 'en_attente',
                    'type_rdv'   => $request->type_rdv ?? 'Professionnel'
                ]));
            });

            if ($rdv->email_hote) {
                Mail::to($rdv->email_hote)->send(new NotificationRendezVous($rdv));
            }

            return redirect()->route('rendez_vous.index')->with('success', "Demande enregistrée.");
        } catch (\Exception $e) {
            return back()->with('error', "Erreur : " . $e->getMessage());
        }
    }

    /**
     * 4. CONFIRMATION SIMPLE
     */
    public function updateStatut($id, $statut)
    {
        $rdv = RendezVous::with('visiteur')->findOrFail($id);

        if (in_array($rdv->statut, ['en_cours', 'termine'])) {
            return redirect()->route('action.reussie', ['id' => $id, 'statut' => $rdv->statut]);
        }

        DB::transaction(function () use ($rdv, $statut) {
            $rdv->update(['statut' => $statut]);
            
            // Envoi Mail au Visiteur
            if ($rdv->visiteur && $rdv->visiteur->email) {
                Mail::to($rdv->visiteur->email)->send(new DecisionAgentNotification($rdv, $statut));
            }

            // Envoi SMS si confirmé
            if ($statut === 'confirme' && $rdv->visiteur->telephone) {
                $dateF = Carbon::parse($rdv->date_rendez_vous)->format('d/m/Y');
                $msg = "FCPB : Votre RDV est CONFIRME pour le $dateF a {$rdv->heure_debut}.";
                $this->envoyerSMS($rdv->visiteur->telephone, $msg);
            }
        });

        return redirect()->route('action.reussie', ['id' => $id, 'statut' => $statut]);
    }

    /**
     * 5. GESTION DU REFUS
     */
    public function formularioRefus($id) 
    {
        $rdv = RendezVous::findOrFail($id);
        return view('Gestion.notifications.motif_refus', compact('rdv'));
    }

    public function validerRefus(Request $request, $id) 
    {
        $request->validate(['motif' => 'nullable|string|max:200']);
        $rdv = RendezVous::with('visiteur')->findOrFail($id);
        
        $motifText = trim($request->motif) ?: 'RAS';

        $rdv->update(['statut' => 'refuse', 'notes' => $motifText]);

        // Mail au visiteur
        if ($rdv->visiteur && $rdv->visiteur->email) {
            Mail::to($rdv->visiteur->email)->send(new DecisionAgentNotification($rdv, 'refuse'));
        }

        if ($rdv->visiteur->telephone) {
            $this->envoyerSMS($rdv->visiteur->telephone, "FCPB : RDV refuse. Motif : " . $motifText);
        }

        return redirect()->route('action.reussie', ['id' => $id, 'statut' => 'refuse']);
    }

    /**
     * 6. REPROGRAMMATION
     */
    public function formulaireReprogrammation($id)
    {
        $rdv = RendezVous::with('visiteur')->findOrFail($id);
        return view('rendez_vous.reprogrammer', ['rendez_vous' => $rdv]);
    }

    public function validerReprogrammation(Request $request, $id) 
    {
        $request->validate([
            'nouvelle_date' => [
                'required', 'date', 'after_or_equal:today',
                function ($attribute, $value, $fail) {
                    if (Carbon::parse($value)->isWeekend()) $fail("Fermé le weekend.");
                },
            ],
            'nouvelle_heure' => [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value >= '12:30' && $value < '13:30') $fail("Pause déjeuner (12h30-13h30).");
                    if ($value < '08:00' || $value >= '16:00') $fail("Fermé (16h00-08h00).");
                },
            ],
            'motif' => 'nullable|string'
        ]);
        
        $rdv = RendezVous::with('visiteur')->findOrFail($id);
        $rdv->update([
            'date_rendez_vous' => $request->nouvelle_date,
            'heure_debut'      => $request->nouvelle_heure,
            'statut'           => 'reprogramme',
            'notes'            => $request->motif ?: 'RAS'
        ]);

        // Mail au visiteur
        if ($rdv->visiteur && $rdv->visiteur->email) {
            Mail::to($rdv->visiteur->email)->send(new DecisionAgentNotification($rdv, 'reprogramme'));
        }

        if ($rdv->visiteur->telephone) {
            $dateF = Carbon::parse($request->nouvelle_date)->format('d/m/Y');
            $msg = "FCPB : Votre RDV est REPROGRAMME au $dateF a {$request->nouvelle_heure}.";
            $this->envoyerSMS($rdv->visiteur->telephone, $msg);
        }

        return redirect()->route('action.reussie', ['id' => $id, 'statut' => 'reprogramme']);
    }

    /**
     * 7. ARRIVÉE (Check-in)
     */
    public function checkIn(Request $request, $id)
    {
        $request->validate(['badge_id' => 'required|exists:badges,id']);

        try {
            DB::transaction(function () use ($request, $id) {
                $rdv = RendezVous::lockForUpdate()->findOrFail($id);
                $badge = Badge::lockForUpdate()->findOrFail($request->badge_id);

                if ($badge->statut !== 'disponible') throw new \Exception('Badge occupé.');

                $rdv->update(['statut' => 'en_cours', 'date_entree' => now(), 'badge_id' => $badge->id]);
                $badge->update(['statut' => 'occupe']);

                Visite::create([
                    'visiteur_id' => $rdv->visiteur_id,
                    'agent_id'    => $rdv->agent_id,
                    'user_id'     => auth()->id(),
                    'heure_entree'=> now(),
                    'statut'      => 'en_cours',
                    'badge_id'    => $badge->id,
                    'rendez_vous_id' => $rdv->id
                ]);
            });
            return back()->with('success', "Visiteur entré.");
        } catch (\Exception $e) { 
            return back()->with('error', $e->getMessage()); 
        }
    }

    /**
     * 8. DÉPART (Check-out)
     */
    public function checkOut($id)
    {
        DB::transaction(function () use ($id) {
            $rdv = RendezVous::findOrFail($id);
            $visite = Visite::where('rendez_vous_id', $rdv->id)->where('statut', 'en_cours')->first();
            
            if ($visite) {
                $visite->update(['heure_sortie' => now(), 'statut' => 'termine']);
                Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);
            }
            $rdv->update(['statut' => 'termine', 'date_sortie' => now()]);
        });
        return back()->with('success', "Visite terminée.");
    }

    /**
     * 9. SUPPRESSION
     */
    public function destroy($id)
    {
        $rdv = RendezVous::findOrFail($id);
        if ($rdv->statut === 'en_cours') return back()->with('error', "Action impossible : visite en cours.");
        $rdv->delete();
        return redirect()->route('rendez_vous.index')->with('success', "Supprimé.");
    }

    /**
     * 10. SMS TWILIO
     */
    private function envoyerSMS($telephone, $message)
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = config('services.twilio.from');

        if (empty($sid) || str_contains($sid, 'ACXXXX')) return;

        try {
            $client = new TwilioClient($sid, $token);
            $client->messages->create($telephone, ['from' => $from, 'body' => $message]);
        } catch (\Exception $e) { 
            Log::error("Twilio Error: " . $e->getMessage()); 
        }
    }
}