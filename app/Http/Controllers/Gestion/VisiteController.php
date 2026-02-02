<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{Visite, Visiteur, RendezVous, Badge, Salle};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth, Log, Storage};
use Carbon\Carbon;

class VisiteController extends Controller
{
    /**
     * 1. Liste des visites avec filtres et recherche.
     */
    public function index(Request $request)
    {
        $query = Visite::with(['visiteur', 'user', 'salle']);

        // Filtrage par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Recherche globale (Nom, Prénom, Badge, Code, Agent)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->whereHas('visiteur', function($sq) use ($search) {
                    $sq->where('nom', 'like', "%{$search}%")
                       ->orWhere('prenom', 'like', "%{$search}%")
                       ->orWhere('telephone', 'like', "%{$search}%");
                })
                ->orWhere('numero_badge', 'like', "%{$search}%")
                ->orWhere('code_visite', 'like', "%{$search}%")
                ->orWhere('agent_visite', 'like', "%{$search}%");
            });
        }

        return view('visites.index', [
            'visites' => $query->latest('heure_entree')->paginate(15)->withQueryString(),
            'stats'   => $this->getStats()
        ]);
    }

    /**
     * 2. Formulaire de création.
     */
    public function create()
    {
        return view('visites.create', [
            'badgesDisponibles' => Badge::where('statut', 'disponible')->orderBy('code')->get(),
            'sallesDisponibles' => Salle::where('statut', 'disponible')->orderBy('nom')->get()
        ]);
    }

    /**
     * 3. Affiche les détails d'une visite (AJOUTÉ).
     */
    public function show(Visite $visite)
    {
        // On charge les relations nécessaires pour la vue show
        $visite->load(['visiteur', 'user', 'salle', 'badge']);
        
        return view('visites.show', compact('visite'));
    }

    /**
     * 4. Recherche AJAX pour Select2 (Visiteurs).
     */
    public function searchVisiteur(Request $request)
    {
        $search = $request->get('q');
        if (!$search || strlen($search) < 2) return response()->json([]);

        $visiteurs = Visiteur::where('statut', 'actif') 
            ->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('numero_piece', 'like', "%{$search}%")
                  ->orWhere('telephone', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();

        $results = $visiteurs->map(function ($v) {
            return [
                'id'    => $v->id,
                'text'  => strtoupper($v->nom) . " " . $v->prenom . " (" . $v->telephone . ")",
                'piece' => $v->numero_piece ?? 'N/A',
                'photo' => ($v->photo && Storage::disk('public')->exists($v->photo)) 
                            ? asset('storage/' . $v->photo) 
                            : asset('images/default-avatar.png')
            ];
        });

        return response()->json($results);
    }

    /**
     * 5. Enregistrement d'une visite.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'visiteur_id'    => 'required|exists:visiteurs,id',
            'salle_id'       => 'required|exists:salles,id',
            'numero_badge'   => 'required|exists:badges,code', 
            'service_visite' => 'required|string|max:255',
            'agent_visite'   => 'required|string|max:255',
            'motif'          => 'required|string|max:255',
            'rendez_vous_id' => 'nullable|exists:rendez_vous,id',
        ]);

        // Sécurité : Empêcher les doublons de présence
        $dejaPresent = Visite::where('visiteur_id', $validated['visiteur_id'])
            ->where('statut', Visite::STATUT_EN_COURS)
            ->exists();

        if ($dejaPresent) {
            return back()->withInput()->with('error', "Ce visiteur est déjà présent dans les locaux.");
        }

        try {
            DB::transaction(function () use ($validated, $request) {
                $badge = Badge::where('code', $validated['numero_badge'])->firstOrFail();

                // Création de la visite
                Visite::create([
                    'visiteur_id'    => $validated['visiteur_id'],
                    'salle_id'       => $validated['salle_id'],
                    'user_id'        => Auth::id(),
                    'service_visite' => $validated['service_visite'],
                    'agent_visite'   => $validated['agent_visite'],
                    'motif'          => $validated['motif'],
                    'badge_id'       => $badge->id,
                    'numero_badge'   => $badge->code,
                    'statut'         => Visite::STATUT_EN_COURS,
                    'heure_entree'   => now(),
                    'rendez_vous_id' => $request->input('rendez_vous_id'), 
                ]);

                // Mise à jour des statuts des ressources
                $badge->update(['statut' => 'occupe']);
                Salle::where('id', $validated['salle_id'])->update(['statut' => 'occupee']);

                // Clôture automatique du RDV si applicable
                if ($request->filled('rendez_vous_id')) {
                    RendezVous::where('id', $request->rendez_vous_id)->update(['statut' => 'termine']);
                }
            });

            return redirect()->route('visites.index')->with('success', "Visite enregistrée avec succès.");
            
        } catch (\Exception $e) {
            Log::error("Erreur Store Visite: " . $e->getMessage());
            return back()->withInput()->with('error', "Échec de l'enregistrement : " . $e->getMessage());
        }
    }

    /**
     * 6. Clôture de la visite (Sortie).
     */
    public function terminer(Visite $visite)
    {
        if ($visite->statut !== Visite::STATUT_EN_COURS) {
            return back()->with('error', "Action impossible : cette visite n'est plus en cours.");
        }

        try {
            DB::transaction(function () use ($visite) {
                $visite->update([
                    'heure_sortie'      => now(),
                    'badge_restitue_at' => now(),
                    'statut'            => Visite::STATUT_TERMINEE
                ]);

                // Libération immédiate des ressources
                if ($visite->badge_id) {
                    Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);
                }

                if ($visite->salle_id) {
                    Salle::where('id', $visite->salle_id)->update(['statut' => 'disponible']);
                }
            });

            return redirect()->route('visites.index')->with('success', "Sortie validée. Badge et salle libérés.");
        } catch (\Exception $e) {
            Log::error("Erreur Terminer Visite: " . $e->getMessage());
            return back()->with('error', "Erreur technique lors de la clôture.");
        }
    }

    /**
     * 7. Annulation.
     */
    public function annuler(Visite $visite)
    {
        try {
            DB::transaction(function () use ($visite) {
                $visite->update(['statut' => Visite::STATUT_ANNULEE]);
                
                Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);
                if ($visite->salle_id) {
                    Salle::where('id', $visite->salle_id)->update(['statut' => 'disponible']);
                }
            });
            return back()->with('success', "La visite a été annulée.");
        } catch (\Exception $e) {
            Log::error("Erreur Annuler Visite: " . $e->getMessage());
            return back()->with('error', "Échec de l'annulation.");
        }
    }

    /**
     * 8. Statistiques simplifiées.
     */
    private function getStats()
    {
        return [
            'visites_jour' => Visite::whereDate('heure_entree', Carbon::today())->count(),
            'en_cours'     => Visite::where('statut', Visite::STATUT_EN_COURS)->count(),
            'terminees'    => Visite::where('statut', Visite::STATUT_TERMINEE)->count(),
        ];
    }
}