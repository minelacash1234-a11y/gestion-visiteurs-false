<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{RendezVous, Visite, Visiteur, Agent, Badge};
use App\Mail\{NotificationRendezVous, DecisionAgentNotification};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\{DB, Mail, Log, URL, Auth};
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Gestionnaire des Rendez-vous - FCPB (Version 2.7 - 2026-03-05)
 * Correction : Tri par date de création (le dernier enregistré reste en haut).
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

        if ($request->filled('date')) {
            $query->whereDate('date_rdv', $request->date);
        }
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $stats = [
            'total'        => (clone $query)->count(),
            'en_attente'   => (clone $query)->where('statut', 'en_attente')->count(),
            'confirmes'    => (clone $query)->where('statut', 'confirme')->count(),
            'reprogrammes' => (clone $query)->where('statut', 'reprogramme')->count(),
            'refuses'      => (clone $query)->where('statut', 'refuse')->count(),
        ];

        /**
         * CORRECTION ORDRE : On utilise 'created_at' au lieu de 'date_rdv'
         * Cela garantit que le RDV que vous venez de valider s'affiche en PREMIER.
         */
        $rendezVous = $query->orderBy('created_at', 'desc') 
                            ->paginate(15)
                            ->withQueryString();

        return view('rendez_vous.index', compact('rendezVous', 'stats', 'badgesDisponibles'));
    }

    /**
     * 2. ENREGISTREMENT (Store)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'visiteur_id' => 'required|exists:visiteurs,id',
            'agent_id'    => 'required|exists:agents,id',
            'objet'       => 'required|string|max:255',
            'date_rdv'    => $this->getValidationRulesDate(), 
            'heure_debut' => $this->getValidationRulesHeure(),
            'priorite'    => 'required|in:Basse,Normale,Urgente,Très urgente',
        ]);

        try {
            $rdv = DB::transaction(function () use ($validated) {
                $agent = Agent::findOrFail($validated['agent_id']);
                
                return RendezVous::create([
                    'visiteur_id'  => $validated['visiteur_id'],
                    'agent_id'     => $validated['agent_id'],
                    'objet'        => $validated['objet'],
                    'date_rdv'     => $validated['date_rdv'],
                    'heure_debut'  => $validated['heure_debut'],
                    'priorite'     => $validated['priorite'],
                    'nom_hote'     => $agent->nom_complet ?? $agent->nom, 
                    'email_hote'   => $agent->email,
                    'statut'       => 'en_attente',
                    'created_by'   => Auth::id() 
                ]);
            });

            $this->notifierAgentNouveauRDV($rdv);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'id' => $rdv->id, 
                    'message' => 'Le rendez-vous a été enregistré avec succès.'
                ]);
            }

            return redirect()->route('rendez_vous.index')->with('success', "Le rendez-vous a été enregistré.");

        } catch (\Exception $e) {
            Log::error("Erreur fatale Store RDV: " . $e->getMessage());
            if ($request->ajax()) {
                return response()->json(['success' => false, 'error' => "Erreur technique."], 500);
            }
            return back()->withInput()->with('error', "Une erreur technique est survenue.");
        }
    }

    private function getValidationRulesDate() {
        return [
            'required', 'date', 'after_or_equal:today',
            function ($attribute, $value, $fail) {
                if (Carbon::parse($value)->isWeekend()) {
                    $fail("La FCPB est fermée les samedis et dimanches.");
                }
            },
        ];
    }

    private function getValidationRulesHeure() {
        return [
            'required',
            function ($attribute, $value, $fail) {
                $h = Carbon::parse($value)->format('H:i');
                if ($h < '08:00' || $h >= '16:00') {
                    $fail("Les rendez-vous doivent être fixés entre 08h00 et 16h00.");
                }
                if ($h >= '12:30' && $h < '13:30') {
                    $fail("Pause déjeuner FCPB (12h30 - 13h30).");
                }
            },
        ];
    }

    public function updateStatut($id, $statut)
    {
        $rdv = RendezVous::findOrFail($id);
        
        if (in_array($rdv->statut, ['confirme', 'refuse']) && $statut !== 'en_cours') {
            if (request()->ajax()) {
                return response()->json(['success' => true, 'statut' => $rdv->statut]);
            }
            return redirect()->route('action.reussie', ['id' => $id, 'statut' => $rdv->statut]);
        }

        DB::transaction(function () use ($rdv, $statut) {
            $rdv->update(['statut' => $statut]);
            
            if ($rdv->visiteur && $rdv->visiteur->email) {
                try {
                    Mail::to($rdv->visiteur->email)->send(new DecisionAgentNotification($rdv, $statut));
                } catch (\Exception $e) { 
                    Log::error("Mail décision visiteur échoué pour RDV #{$rdv->id}"); 
                }
            }
        });

        if (request()->ajax()) {
            return response()->json([
                'success' => true, 
                'statut' => $statut,
                'message' => 'Statut mis à jour avec succès.'
            ]);
        }

        return redirect()->route('action.reussie', ['id' => $id, 'statut' => $statut]);
    }

    public function destroy($id)
    {
        try {
            $rdv = RendezVous::findOrFail($id);
            if (in_array($rdv->statut, ['en_cours', 'termine'])) {
                return back()->with('error', "Suppression impossible.");
            }
            $rdv->delete();
            return request()->ajax() 
                ? response()->json(['success' => true]) 
                : redirect()->route('rendez_vous.index')->with('success', "Supprimé.");
        } catch (\Exception $e) {
            return back()->with('error', "Échec de la suppression.");
        }
    }

    public function validerRefus(Request $request, $id)
    {
        $request->validate(['motif' => 'required|string|max:255']);
        $rdv = RendezVous::findOrFail($id);
        
        DB::transaction(function () use ($rdv, $request) {
            $rdv->update([
                'statut' => 'refuse', 
                'motif_statut' => $request->motif, 
                'reponse_agent' => $request->motif
            ]);
            
            if ($rdv->visiteur && $rdv->visiteur->email) {
                try { Mail::to($rdv->visiteur->email)->send(new DecisionAgentNotification($rdv, 'refuse')); } catch (\Exception $e) {}
            }
        });
        
        return redirect()->route('action.reussie', ['id' => $id, 'statut' => 'refuse']);
    }

    public function validerReprogrammation(Request $request, $id) 
    {
        $request->validate([
            'nouvelle_date' => $this->getValidationRulesDate(),
            'nouvelle_heure' => $this->getValidationRulesHeure(),
            'motif' => 'required|string'
        ]);
        
        $rdv = RendezVous::findOrFail($id);
        
        DB::transaction(function () use ($rdv, $request) {
            $rdv->update([
                'date_rdv' => $request->nouvelle_date, 
                'heure_debut' => $request->nouvelle_heure,
                'statut' => 'reprogramme', 
                'motif_statut' => $request->motif, 
                'reponse_agent'=> $request->motif 
            ]);
            
            if ($rdv->visiteur && $rdv->visiteur->email) {
                try { Mail::to($rdv->visiteur->email)->send(new DecisionAgentNotification($rdv, 'reprogramme')); } catch (\Exception $e) {}
            }
        });
        
        return redirect()->route('action.reussie', ['id' => $id, 'statut' => 'reprogramme']);
    }

    private function notifierAgentNouveauRDV($rdv)
    {
        if (empty($rdv->email_hote)) return;
        try {
            $urls = [
                'urlConfirmer'    => URL::signedRoute('rendez_vous.updateStatut', ['id' => $rdv->id, 'statut' => 'confirme']),
                'urlRefuser'      => URL::signedRoute('rendez_vous.formulaireRefus', ['id' => $rdv->id]),
                'urlReprogrammer' => URL::signedRoute('rendez_vous.formulaireReprogrammation', ['id' => $rdv->id]),
            ];
            Mail::to($rdv->email_hote)->send(new NotificationRendezVous($rdv, $urls));
        } catch (\Exception $e) {
            Log::warning("RDV #{$rdv->id} : Mail non envoyé.");
        }
    }

    public function show($id) { 
        $rdv = RendezVous::with(['visiteur', 'agent', 'badge'])->findOrFail($id); 
        return view('rendez_vous.show', compact('rdv')); 
    }

    public function formulaireReprogrammation($id) { 
        $rdv = RendezVous::findOrFail($id); 
        return view('rendez_vous.reprogrammer', compact('rdv')); 
    }

    public function formulaireRefus($id) { 
        $rdv = RendezVous::findOrFail($id); 
        return view('rendez_vous.refuser', compact('rdv')); 
    }
    
    public function genererPDF($id)
    {
        $rdv = RendezVous::with(['visiteur', 'agent'])->findOrFail($id);
        $pdf = Pdf::loadView('rendez_vous.pdf_recapitulatif', [
            'rdv' => $rdv, 
            'dateEdition' => now()->format('d/m/Y H:i')
        ]);
        return $pdf->download("FCPB_RDV_{$rdv->id}.pdf");
    }
}