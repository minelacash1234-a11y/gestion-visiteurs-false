<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use App\Models\Visite;
use App\Models\Agent;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SalleController extends Controller
{
    /**
     * 1. Liste des salles avec stats dynamiques
     */
    public function index(Request $request)
    {
        try {
            // --- CALCUL DES STATS ---
            $allSalles = Salle::all();
            
            $stats = [
                'total'       => $allSalles->count(),
                'occupees'    => $allSalles->where('statut_reel', 'Occupée')->count(),
                'maintenance' => $allSalles->whereIn('statut_reel', ['Maintenance', 'Sécurité'])->count(),
                'libres'      => $allSalles->where('statut_reel', 'Libre')->count(),
            ];

            // --- QUERY AVEC FILTRES ---
            $query = Salle::query();

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nom', 'LIKE', "%{$search}%")
                      ->orWhere('batiment', 'LIKE', "%{$search}%");
                });
            }

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            $salles = $query->orderBy('nom', 'asc')->paginate(15)->withQueryString();

            return view('gestion.salles.index', compact('stats', 'salles'));

        } catch (\Exception $e) {
            Log::error("Erreur Index Salle: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur de chargement des salles.');
        }
    }

    /**
     * 2. Stocker une nouvelle salle
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'          => 'required|string|max:255|unique:salles,nom',
            'batiment'     => 'required|string|max:100',
            'etage'        => 'required|string',
            'type'         => 'required|in:Réunion,Conférence,Sécurité,Bureau',
            'capacite'     => 'required|integer|min:1',
            'capacite_max' => 'nullable|integer|gte:capacite',
        ]);

        try {
            Salle::create([
                'nom'             => strtoupper($validated['nom']),
                'batiment'        => $validated['batiment'],
                'etage'           => $validated['etage'],
                'type'            => $validated['type'],
                'capacite'        => $validated['capacite'],
                'capacite_max'    => $validated['capacite_max'] ?? $validated['capacite'],
                'statut'          => 'Libre', // CORRECTION : Changé de 'Auto' à 'Libre' pour éviter l'affichage "INCONNU"
                'places_occupees' => 0,
            ]);

            return redirect()->back()->with('success', 'La salle a été créée avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur Store Salle: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Erreur technique lors de la création.');
        }
    }

    /**
     * 3. MISE À JOUR
     */
    public function update(Request $request, $id)
    {
        $salle = Salle::findOrFail($id);

        $validated = $request->validate([
            'nom'          => 'required|string|max:255|unique:salles,nom,' . $id,
            'batiment'     => 'required|string|max:100',
            'etage'        => 'required|string',
            'type'         => 'required|in:Réunion,Conférence,Sécurité,Bureau',
            'capacite'     => 'required|integer|min:1',
            'capacite_max' => 'nullable|integer|gte:capacite',
            'statut'       => 'required|in:Auto,Libre,Occupée,Maintenance,Sécurité',
            'commentaire_technique' => 'nullable|string|max:255'
        ]);

        try {
            $validated['nom'] = strtoupper($validated['nom']);
            $salle->update($validated);

            return redirect()->route('salles.index')->with('success', 'La salle a été mise à jour avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur Update Salle ID $id: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * 4. Mise à jour rapide du Statut (AJAX)
     */
    public function updateStatut(Request $request, $id)
    {
        $validated = $request->validate([
            'statut' => 'required|in:Auto,Libre,Occupée,Maintenance,Sécurité',
            'commentaire_technique' => 'nullable|string|max:255'
        ]);

        try {
            return DB::transaction(function () use ($validated, $id, $request) {
                $salle = Salle::findOrFail($id);
                $nouveauStatut = $validated['statut'];

                // Fermeture forcée : on libère les badges et termine les visites
                if (in_array($nouveauStatut, ['Maintenance', 'Sécurité'])) {
                    $visites = Visite::where('salle_id', $salle->id)->where('statut', 'en_cours')->get();
                    foreach ($visites as $visite) {
                        Badge::where('id', $visite->badge_id)->update(['statut' => 'disponible']);
                        $visite->update([
                            'heure_sortie' => now(),
                            'statut' => 'termine',
                            'motif_sortie' => "Fermeture forcée : " . $nouveauStatut
                        ]);
                    }
                    $salle->places_occupees = 0;
                }

                $salle->statut = $nouveauStatut;
                $salle->commentaire_technique = $validated['commentaire_technique'] ?? $salle->commentaire_technique;
                $salle->save();

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'new_status' => $salle->statut_reel,
                        'message' => "Statut mis à jour."
                    ]);
                }

                return redirect()->back()->with('success', "Le statut a été mis à jour.");
            });
        } catch (\Exception $e) {
            Log::error("Erreur Statut ID $id: " . $e->getMessage());
            return $request->ajax() 
                ? response()->json(['success' => false, 'message' => "Erreur technique."])
                : redirect()->back()->with('error', "Une erreur est survenue.");
        }
    }

    /**
     * 5. Suppression
     */
    public function destroy($id)
    {
        try {
            $salle = Salle::findOrFail($id);

            if ($salle->places_occupees > 0) {
                return redirect()->back()->with('error', 'Impossible : des personnes sont dans cette salle.');
            }

            DB::transaction(function () use ($salle) {
                Agent::where('salle_id', $salle->id)->update(['salle_id' => null]);
                $salle->delete();
            });

            return redirect()->route('salles.index')->with('success', 'Salle supprimée.');
        } catch (\Exception $e) {
            Log::error("Erreur Delete ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * 6. Détails
     */
    public function show($id)
    {
        try {
            $salle = Salle::with(['visites' => function($q) {
                $q->orderBy('created_at', 'desc')->limit(10);
            }, 'visites.visiteur', 'reservations'])->findOrFail($id);

            return view('gestion.salles.show', compact('salle'));
        } catch (\Exception $e) {
            return redirect()->route('salles.index')->with('error', 'Salle introuvable.');
        }
    }
}