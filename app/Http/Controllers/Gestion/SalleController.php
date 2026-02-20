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
            $heureActuelle = $maintenant->format('H:i');

            // --- LOGIQUE DES COMPTEURS ---
            $allSalles = Salle::all();
            
            $stats = [
                'total'        => $allSalles->count(),
                'libres'       => 0,
                'occupees'     => 0, // Visiteurs physiques
                'rdv_en_cours' => 0, // Réservations horaires [cite: 2026-02-09]
                'maintenance'  => 0,
            ];

            foreach ($allSalles as $salle) {
                // 1. Priorité Maintenance / Sécurité
                if (in_array($salle->statut, ['Maintenance', 'Sécurité'])) {
                    $stats['maintenance']++;
                } 
                // 2. Occupation physique (Priorité 2)
                elseif ($salle->places_occupees > 0) {
                    $stats['occupees']++;
                }
                // 3. Réservation horaire (Priorité 3)
                else {
                    $hasResa = Reservation::where('salle_id', $salle->id)
                        ->whereDate('date_reservation', $aujourdhui)
                        ->where('heure_debut', '<=', $heureActuelle)
                        ->where('heure_fin', '>=', $heureActuelle)
                        ->exists();
                    
                    if ($hasResa) {
                        $stats['rdv_en_cours']++;
                    } else {
                        $stats['libres']++;
                    }
                }
            }

            // --- FILTRAGE & RECHERCHE ---
            $query = Salle::with(['reservations' => function($q) use ($aujourdhui) {
                $q->whereDate('date_reservation', $aujourdhui)->orderBy('heure_debut', 'asc');
            }]);

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'LIKE', "%{$search}%")
                      ->orWhere('batiment', 'LIKE', "%{$search}%");
                });
            }

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            $salles = $query->orderBy('nom', 'asc')->paginate(15);

            return view('gestion.salles.index', compact('stats', 'salles'));

        } catch (\Exception $e) {
            Log::error("Erreur Index Salle: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur de chargement des données.');
        }
    }

    /**
     * 2. Détails d'une salle
     */
    public function show($id)
    {
        try {
            $salle = Salle::with([
                'agents', 
                'reservations' => function($q) {
                    $q->orderBy('date_reservation', 'desc')->orderBy('heure_debut', 'asc');
                }, 
                'visites' => function($q) {
                    $q->whereNull('heure_sortie')->with('visiteur');
                }
            ])->findOrFail($id);
            
            $alerteSeuil = $salle->places_occupees > $salle->capacite_max;

            return view('gestion.salles.show', compact('salle', 'alerteSeuil'));
        } catch (\Exception $e) {
            Log::error("Erreur Show Salle ID $id: " . $e->getMessage());
            return redirect()->route('salles.index')->with('error', 'Salle introuvable.');
        }
    }

    /**
     * 3. Stocker une nouvelle salle (CORRECTION validation.in)
     */
    public function store(Request $request)
    {
        // On autorise "Bureau" car il est souvent utilisé dans les formulaires
        $validated = $request->validate([
            'nom'          => 'required|string|max:255|unique:salles,nom',
            'batiment'     => 'required|string|max:100',
            'etage'        => 'required|string|max:50',
            'type'         => 'required|in:Réunion,Conférence,Sécurité,Bureau', 
            'capacite'     => 'required|integer|min:1',
            'capacite_max' => 'required|integer|gte:capacite',
        ], [
            'type.in' => 'Le type d\'espace sélectionné n\'est pas valide.',
            'capacite_max.gte' => 'Le seuil de sécurité doit être supérieur ou égal à la capacité nominale.'
        ]);

        try {
            Salle::create([
                'nom'             => strtoupper($validated['nom']),
                'batiment'        => $validated['batiment'],
                'etage'           => $validated['etage'],
                'type'            => $validated['type'],
                'capacite'        => $validated['capacite'],
                'capacite_max'    => $validated['capacite_max'],
                'places_occupees' => 0,
                'statut'          => 'Libre',
            ]);

            return redirect()->route('salles.index')->with('success', 'Salle créée avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur Store Salle: " . $e->getMessage());
            return redirect()->back()->with('error', 'Échec de la création.')->withInput();
        }
    }

    /**
     * 4. Mise à jour du Statut
     */
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|string|in:Libre,Occupée,Maintenance,Sécurité'
        ]);

        try {
            DB::transaction(function() use ($request, $id) {
                $salle = Salle::lockForUpdate()->findOrFail($id);
                $nouveauStatut = $request->statut;

                // Sécurité : Si maintenance, on libère la salle immédiatement
                if (in_array($nouveauStatut, ['Maintenance', 'Sécurité'])) {
                    Visite::where('salle_id', $salle->id)
                          ->whereNull('heure_sortie')
                          ->update([
                              'statut' => 'annulee', 
                              'heure_sortie' => now()
                          ]);
                    $salle->places_occupees = 0;
                }

                $salle->statut = $nouveauStatut;
                $salle->save();
            });

            return redirect()->back()->with('success', 'Statut de sécurité mis à jour.');
        } catch (\Exception $e) {
            Log::error("Erreur Update Statut ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur lors de la modification.");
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
                return redirect()->back()->with('error', 'Action refusée : salle actuellement occupée.');
            }

            DB::transaction(function() use ($salle) {
                // Nettoyage des relations avant suppression
                $salle->agents()->update(['salle_id' => null]);
                $salle->reservations()->delete();
                $salle->delete();
            });

            return redirect()->route('salles.index')->with('success', 'Salle retirée du système.');
        } catch (\Exception $e) {
            Log::error("Erreur Delete Salle ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur de suppression.');
        }
    }
}