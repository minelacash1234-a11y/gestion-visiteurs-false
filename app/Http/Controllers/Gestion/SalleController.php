<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\{Salle, Visite, Agent, Badge};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log};
use Carbon\Carbon;

class SalleController extends Controller
{
    /**
     * 1. Liste des salles avec stats dynamiques
     */
    public function index(Request $request)
    {
        try {
            $query = Salle::withCount(['agents', 'visites' => function($q) {
                $q->where('statut', 'en_cours');
            }]);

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

            $allSalles = Salle::all();
            $stats = [
                'total'       => $allSalles->count(),
                'occupees'    => $allSalles->filter(fn($s) => $s->statut_reel === 'Occupée')->count(),
                'maintenance' => $allSalles->filter(fn($s) => in_array($s->statut, ['Maintenance', 'Sécurité']))->count(),
                'libres'      => $allSalles->filter(fn($s) => $s->statut_reel === 'Libre')->count(),
            ];

            return view('gestion.salles.index', compact('stats', 'salles'));

        } catch (\Exception $e) {
            Log::error("Erreur Index Salle: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors du chargement des données.');
        }
    }

    /**
     * 2. Stocker une nouvelle salle (Initialisation automatique à 0)
     * Note : Suppression de la saisie manuelle du nombre d'agents
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'      => 'required|string|max:255|unique:salles,nom',
            'batiment' => 'required|string|max:100',
            'etage'    => 'required|string',
            'type'     => 'required|in:Réunion,Conférence,Sécurité,Bureau',
        ], [
            'nom.unique'   => 'Impossible d\'enregistrer : une salle ou un bureau avec ce nom existe déjà.',
            'nom.required' => 'Le nom est obligatoire.',
        ]);

        try {
            Salle::create([
                'nom'             => strtoupper($validated['nom']),
                'batiment'        => $validated['batiment'],
                'etage'           => $validated['etage'],
                'type'            => $validated['type'],
                'capacite'        => 0, // Sera calculé dynamiquement par le modèle
                'capacite_max'    => 0, // Sera calculé dynamiquement par le modèle
                'statut'          => 'Auto',
                'places_occupees' => 0,
            ]);

            return redirect()->back()->with('success', 'Le bureau a été créé avec succès (Initialisé à 0/0).');
        } catch (\Exception $e) {
            Log::error("Erreur Store Salle: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Erreur technique lors de la création.');
        }
    }

    /**
     * 3. Mise à jour
     */
    public function update(Request $request, Salle $salle)
    {
        $validated = $request->validate([
            'nom'                   => 'required|string|max:255|unique:salles,nom,' . $salle->id,
            'batiment'              => 'required|string|max:100',
            'etage'                 => 'required|string',
            'type'                  => 'required|in:Réunion,Conférence,Sécurité,Bureau',
            'statut'                => 'required|in:Auto,Maintenance,Sécurité',
            'commentaire_technique' => 'nullable|string|max:255'
        ], [
            'nom.unique' => 'Ce nom de salle est déjà utilisé par un autre emplacement.',
        ]);

        try {
            $salle->update([
                'nom'                   => strtoupper($validated['nom']),
                'batiment'              => $validated['batiment'],
                'etage'                 => $validated['etage'],
                'type'                  => $validated['type'],
                'statut'                => $validated['statut'],
                'commentaire_technique' => $validated['commentaire_technique']
            ]);

            return redirect()->route('salles.index')->with('success', 'La salle a été mise à jour.');
        } catch (\Exception $e) {
            Log::error("Erreur Update Salle ID {$salle->id}: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Erreur lors de la modification.');
        }
    }

    /**
     * 4. Mise à jour rapide du Statut
     */
    public function updateStatut(Request $request, Salle $salle)
    {
        $validated = $request->validate([
            'statut'                => 'required|in:Auto,Maintenance,Sécurité',
            'commentaire_technique' => 'nullable|string|max:255'
        ]);

        try {
            $salle->update([
                'statut'                => $validated['statut'],
                'commentaire_technique' => $validated['commentaire_technique'] ?? $salle->commentaire_technique
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success'     => true,
                    'new_status'  => $salle->statut,
                    'statut_reel' => $salle->statut_reel,
                    'message'     => "Statut mis à jour."
                ]);
            }

            return redirect()->back()->with('success', "Statut mis à jour.");

        } catch (\Exception $e) {
            Log::error("Erreur Statut Salle ID {$salle->id}: " . $e->getMessage());
            return $request->ajax() 
                ? response()->json(['success' => false, 'message' => "Erreur technique."])
                : redirect()->back()->with('error', "Une erreur est survenue.");
        }
    }

    /**
     * 5. Suppression sécurisée
     */
    public function destroy(Salle $salle)
    {
        try {
            if ($salle->statut_reel === 'Occupée' || $salle->statut_reel === 'Partielle') {
                return redirect()->back()->with('error', 'Action impossible : la salle est actuellement occupée.');
            }

            DB::transaction(function () use ($salle) {
                Agent::where('salle_id', $salle->id)->update([
                    'salle_id'    => null,
                    'is_occupied' => false
                ]);
                
                $salle->delete();
            });

            return redirect()->route('salles.index')->with('success', 'La salle a été supprimée.');
        } catch (\Exception $e) {
            Log::error("Erreur Delete Salle ID {$salle->id}: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * 6. Fiche détaillée
     */
    public function show(Salle $salle)
    {
        $salle->load([
            'agents', 
            'visites' => function($q) {
                $q->latest()->limit(10);
            }, 
            'visites.visiteur'
        ]);

        return view('gestion.salles.show', compact('salle'));
    }
}