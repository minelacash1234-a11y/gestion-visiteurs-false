<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalleController extends Controller
{
    /**
     * 1. Affiche la liste des salles avec statistiques.
     */
    public function index()
    {
        try {
            // Optimisation : GroupBy pour éviter plusieurs requêtes COUNT
            $counts = Salle::select('statut', DB::raw('count(*) as total'))
                ->groupBy('statut')
                ->pluck('total', 'statut')
                ->toArray();

            $stats = [
                'total'       => array_sum($counts),
                'disponibles' => $counts['disponible'] ?? 0,
                'occupees'    => $counts['occupee'] ?? 0,
            ];

            $salles = Salle::orderBy('nom', 'asc')->paginate(10);

            return view('gestion.salles.index', compact('stats', 'salles'));

        } catch (\Exception $e) {
            Log::error("Erreur Index Salle: " . $e->getMessage());
            return view('gestion.salles.index', [
                'stats' => ['total' => 0, 'disponibles' => 0, 'occupees' => 0],
                'salles' => collect([])
            ])->with('error', 'Erreur de connexion à la base de données.');
        }
    }

    /**
     * 2. Stocker une nouvelle salle.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'      => 'required|string|max:255|unique:salles,nom',
            'etage'    => 'required|string|max:50',
            'capacite' => 'nullable|integer|min:0',
        ]);

        try {
            Salle::create([
                'nom'      => $validated['nom'],
                'etage'    => $validated['etage'],
                'capacite' => $validated['capacite'] ?? 0,
                'statut'   => 'disponible', 
            ]);

            return redirect()->route('salles.index')
                ->with('success', 'La salle a été enregistrée avec succès.');

        } catch (\Exception $e) {
            Log::error("Erreur Store Salle: " . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la salle.')
                ->withInput();
        }
    }

    /**
     * 3. Mettre à jour le statut (Compatible AJAX pour vos Toasts).
     */
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|string|in:disponible,occupee,maintenance'
        ]);

        try {
            $salle = Salle::findOrFail($id);
            $oldStatut = $salle->statut;
            $salle->update(['statut' => $request->statut]);

            // Réponse spécifique pour AJAX (JavaScript)
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "La salle est maintenant : " . ucfirst($request->statut),
                    'statut'  => $request->statut
                ]);
            }

            return redirect()->back()->with('success', 'Statut mis à jour.');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Erreur lors de la mise à jour.'], 500);
            }
            return redirect()->back()->with('error', 'Impossible de modifier le statut.');
        }
    }

    /**
     * 4. Supprimer une salle.
     */
    public function destroy($id)
    {
        try {
            $salle = Salle::findOrFail($id);
            $salle->delete();

            return redirect()->back()->with('success', 'La salle a été supprimée.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur : Cette salle ne peut pas être supprimée.');
        }
    }
}