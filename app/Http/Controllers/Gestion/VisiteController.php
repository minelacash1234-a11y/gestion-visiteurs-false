<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{Visite, Visiteur, RendezVous, Badge, Salle, Agent};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Auth, Log};
use Illuminate\Support\Str;
use Carbon\Carbon;

class VisiteController extends Controller
{
    // Constantes de statut
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_TERMINE = 'terminee';

    /**
     * 1. Liste des visites avec recherche et filtres
     */
    public function index(Request $request)
    {
        $query = Visite::with(['visiteur', 'user', 'agent', 'salle']);

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Recherche globale
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->whereHas('visiteur', function($sq) use ($search) {
                    $sq->where('nom', 'like', "%{$search}%")
                       ->orWhere('prenom', 'like', "%{$search}%")
                       ->orWhere('telephone', 'like', "%{$search}%");
                })
                ->orWhere('agent_visite', 'like', "%{$search}%")
                ->orWhere('numero_badge', 'like', "%{$search}%")
                ->orWhere('code_visite', 'like', "%{$search}%");
            });
        }

        return view('visites.index', [
            'visites' => $query->latest('heure_entree')->paginate(15)->withQueryString(),
            'stats'   => $this->getStats()
        ]);
    }

    /**
     * 2. Formulaire de création
     */
    public function create()
    {
        return view('visites.create', [
            'badgesDisponibles' => Badge::where('statut', 'disponible')->orderBy('code')->get(),
            'sallesDisponibles' => Salle::whereRaw('places_occupees < capacite')->orderBy('nom')->get(),
            'agents'            => Agent::where('statut', 'Actif')->orderBy('nom_complet')->get()
        ]);
    }

    /**
     * 3. Affichage des détails
     */
    public function show($id)
    {
        $visite = Visite::with(['visiteur', 'agent', 'salle', 'user', 'badge'])->findOrFail($id);
        return view('visites.show', compact('visite'));
    }

    /**
     * 4. API AJAX : Récupération des infos de l'agent pour le formulaire
     */
    public function getAgentDetails($id)
    {
        $agent = Agent::with('salle')->find($id);
        if ($agent) {
            return response()->json([
                'salle_id'  => $agent->salle_id,
                'nom_salle' => $agent->salle->nom ?? 'N/A',
                'etage'     => $agent->salle->etage ?? 'N/A',
                'service'   => $agent->fonction ?? $agent->service ?? 'N/A'
            ]);
        }
        return response()->json(['error' => 'Agent non trouvé'], 404);
    }

    /**
     * 5. Enregistrement d'une nouvelle visite
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'visiteur_id'    => 'required|exists:visiteurs,id',
            'agent_id'       => 'required|exists:agents,id',
            'salle_id'       => 'nullable|exists:salles,id',
            'numero_badge'   => 'required|exists:badges,code', 
            'motif'          => 'required|string|max:255',
            'rendez_vous_id' => 'nullable|exists:rendez_vous,id',
        ]);

        // Vérification si le visiteur n'est pas déjà présent
        $dejaPresent = Visite::where('visiteur_id', $validated['visiteur_id'])
                            ->where('statut', self::STATUT_EN_COURS)
                            ->exists();

        if ($dejaPresent) {
            return back()->withInput()->with('error', "Ce visiteur est déjà enregistré comme étant présent.");
        }

        try {
            DB::transaction(function () use ($validated) {
                // Verrouillage du badge pour éviter les réservations simultanées
                $badge = Badge::where('code', $validated['numero_badge'])->lockForUpdate()->firstOrFail();
                $agent = Agent::findOrFail($validated['agent_id']);
                
                $salleId = $validated['salle_id'] ?: $agent->salle_id;

                // Création de la visite
                Visite::create([
                    'visiteur_id'    => $validated['visiteur_id'],
                    'agent_id'       => $validated['agent_id'],
                    'agent_visite'   => $agent->nom_complet,
                    'service_visite' => $agent->fonction ?? $agent->service, 
                    'salle_id'       => $salleId,
                    'user_id'        => Auth::id(),
                    'motif'          => $validated['motif'],
                    'badge_id'       => $badge->id,
                    'numero_badge'   => $badge->code,
                    'statut'         => self::STATUT_EN_COURS,
                    'heure_entree'   => now(),
                    'rendez_vous_id' => $validated['rendez_vous_id'] ?? null,
                    'code_visite'    => 'VIS-' . date('Y') . '-' . strtoupper(Str::random(6)), 
                ]);

                // Mise à jour des états
                $badge->update(['statut' => 'occupe']);
                
                if ($salleId) {
                    $salle = Salle::lockForUpdate()->find($salleId);
                    if ($salle) {
                        $salle->increment('places_occupees');
                    }
                }

                // Clôture automatique du rendez-vous si existant
                if (!empty($validated['rendez_vous_id'])) {
                    RendezVous::where('id', $validated['rendez_vous_id'])->update(['statut' => 'termine']);
                }
            });

            return redirect()->route('visites.index')->with('success', "Arrivée du visiteur enregistrée.");
            
        } catch (\Exception $e) {
            Log::error("Erreur Store Visite: " . $e->getMessage());
            return back()->withInput()->with('error', "Impossible d'enregistrer la visite : " . $e->getMessage());
        }
    }

    /**
     * 6. Validation de la sortie (Clôture)
     */
    public function terminer($id)
    {
        $visite = Visite::findOrFail($id);

        if ($visite->statut === self::STATUT_TERMINE) {
            return back()->with('error', "Cette visite est déjà clôturée.");
        }

        try {
            DB::transaction(function () use ($visite) {
                // Mise à jour de la visite
                $visite->update([
                    'heure_sortie' => now(),
                    'statut'       => self::STATUT_TERMINE 
                ]);

                // Libération du badge
                $badgeId = $visite->badge_id;
                if ($badgeId) {
                    Badge::where('id', $badgeId)->update(['statut' => 'disponible']);
                } else {
                    Badge::where('code', $visite->numero_badge)->update(['statut' => 'disponible']);
                }

                // Mise à jour de la salle
                if ($visite->salle_id) {
                    $salle = Salle::lockForUpdate()->find($visite->salle_id);
                    if ($salle && $salle->places_occupees > 0) {
                        $salle->decrement('places_occupees');
                    }
                }
            });

            return redirect()->route('visites.index')->with('success', "Sortie validée avec succès.");
        } catch (\Exception $e) {
            Log::error("Erreur Terminer Visite: " . $e->getMessage());
            return back()->with('error', "Une erreur est survenue lors de la validation de la sortie.");
        }
    }

    /**
     * Statistiques rapides pour le journal
     */
    private function getStats()
    {
        return [
            'visites_jour' => Visite::whereDate('heure_entree', Carbon::today())->count(),
            'en_cours'     => Visite::where('statut', self::STATUT_EN_COURS)->count(),
            'terminees'    => Visite::where('statut', self::STATUT_TERMINE)->count(),
        ];
    }
}