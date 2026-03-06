<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use App\Models\Visite;
use App\Models\Agent;
use App\Models\Reservation;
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
            $maintenant = Carbon::now();
            $aujourdhui = $maintenant->toDateString();
            $heureActuelle = $maintenant->format('H:i:s');

            // --- CALCUL DES STATS ---
            $stats = [
                'total'       => Salle::count(),
                'occupees'    => Salle::where('statut', 'Occupée')
                                    ->orWhereHas('visites', fn($q) => $q->whereNull('heure_sortie'))
                                    ->orWhereHas('reservations', fn($q) => 
                                        $q->whereDate('date_reservation', $aujourdhui)
                                          ->where('heure_debut', '<=', $heureActuelle)
                                          ->where('heure_fin', '>=', $heureActuelle)
                                    )->distinct()->count(),
                'maintenance' => Salle::whereIn('statut', ['Maintenance', 'Sécurité'])->count(),
            ];

            $stats['libres'] = Salle::where('statut', 'Libre')
                ->whereDoesntHave('visites', fn($q) => $q->whereNull('heure_sortie'))
                ->whereDoesntHave('reservations', fn($q) => 
                    $q->whereDate('date_reservation', $aujourdhui)
                      ->where('heure_debut', '<=', $heureActuelle)
                      ->where('heure_fin', '>=', $heureActuelle)
                )->count();

            // --- QUERY AVEC FILTRES ---
            $query = Salle::with(['reservations' => function ($q) use ($aujourdhui) {
                $q->whereDate('date_reservation', $aujourdhui)->orderBy('heure_debut', 'asc');
            }, 'visites' => function($q) {
                $q->whereNull('heure_sortie'); 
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

            $salles = $query->orderBy('id', 'desc')->paginate(15);

            return view('gestion.salles.index', compact('stats', 'salles'));

        } catch (\Exception $e) {
            Log::error("Erreur Index Salle: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur de chargement des données.');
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
            'etage'        => 'required|integer',
            'type'         => 'required|in:Réunion,Conférence,Sécurité,Bureau',
            'capacite'     => 'required|integer|min:1',
            'capacite_max' => 'nullable|integer|gte:capacite',
        ], [
            // Vos messages personnalisés conservés
            'nom.unique'   => 'Désolé, le nom du bureau ou de la salle "' . $request->nom . '" existe déjà dans le système.',
            'nom.required' => 'Le nom du bureau est obligatoire.',
            'type.required' => 'Veuillez sélectionner un type de salle.',
        ]);

        try {
            Salle::create([
                'nom'             => strtoupper($validated['nom']),
                'batiment'        => $validated['batiment'],
                'etage'           => $validated['etage'],
                'type'            => $validated['type'],
                'capacite'        => $validated['capacite'],
                'capacite_max'    => $validated['capacite_max'] ?? $validated['capacite'],
                'statut'          => 'Libre',
            ]);

            return redirect()->back()->with('success', 'La salle a été enregistrée avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur Store Salle: " . $e->getMessage());
            return redirect()->back()->with('error', 'Échec de la création : ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 3. Mise à jour Profil (Édition complète)
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nom'          => 'required|string|max:255|unique:salles,nom,' . $id,
            'batiment'     => 'required|string|max:100',
            'etage'        => 'required|integer',
            'type'         => 'required|in:Réunion,Conférence,Sécurité,Bureau',
            'capacite'     => 'required|integer|min:1',
            'capacite_max' => 'required|integer|gte:capacite',
        ], [
            'nom.unique' => 'Impossible de renommer : ce nom est déjà utilisé par un autre bureau.',
        ]);

        try {
            $salle = Salle::findOrFail($id);
            $salle->update(array_merge($validated, ['nom' => strtoupper($validated['nom'])]));

            return redirect()->back()->with('success', 'Informations de la salle mises à jour.');
        } catch (\Exception $e) {
            Log::error("Erreur Update Salle ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', 'Échec de la mise à jour.');
        }
    }

    /**
     * 4. Mise à jour du Statut
     */
    public function updateStatut(Request $request, $id)
    {
        $validated = $request->validate([
            'statut' => 'required|string|in:Libre,Occupée,Maintenance,Sécurité,Réservée,Partielle',
            'commentaire_technique' => 'nullable|string|max:255'
        ]);

        try {
            return DB::transaction(function () use ($validated, $id) {
                $salle = Salle::findOrFail($id);
                $nouveauStatut = $validated['statut'];

                if (in_array($nouveauStatut, ['Maintenance', 'Sécurité'])) {
                    Visite::where('salle_id', $salle->id)
                          ->whereNull('heure_sortie')
                          ->update([
                              'heure_sortie' => now(),
                              'motif_sortie' => "Fermeture forcée : " . $nouveauStatut
                          ]);
                }

                $salle->statut = $nouveauStatut;
                $salle->commentaire_technique = $validated['commentaire_technique'] ?? $salle->commentaire_technique;
                $salle->save(); 

                return redirect()->back()->with('success', "Statut de la salle {$salle->nom} mis à jour.");
            });
        } catch (\Exception $e) {
            Log::error("Erreur Update Statut ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur : " . $e->getMessage());
        }
    }

    /**
     * 5. Suppression sécurisée
     */
    public function destroy($id)
    {
        try {
            $salle = Salle::findOrFail($id);

            if ($salle->visites()->whereNull('heure_sortie')->exists()) {
                return redirect()->back()->with('error', 'Suppression impossible : des visiteurs sont présents.');
            }

            DB::transaction(function () use ($salle) {
                Agent::where('salle_id', $salle->id)->update(['salle_id' => null]);
                $salle->reservations()->delete();
                $salle->delete();
            });

            return redirect()->route('salles.index')->with('success', 'Salle supprimée avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur Delete Salle ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * 6. Détails de la salle
     */
    public function show($id)
    {
        try {
            $salle = Salle::with(['visites.visiteur', 'reservations'])->findOrFail($id);
            $historiqueVisites = Visite::where('salle_id', $id)
                                    ->with('visiteur')
                                    ->orderBy('created_at', 'desc')
                                    ->limit(10)
                                    ->get();

            return view('gestion.salles.show', compact('salle', 'historiqueVisites'));
        } catch (\Exception $e) {
            Log::error("Erreur Show Salle ID $id: " . $e->getMessage());
            return redirect()->route('salles.index')->with('error', 'Salle introuvable.');
        }
    }
}