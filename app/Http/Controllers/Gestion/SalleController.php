<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use App\Models\Visite;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SalleController extends Controller
{
    /**
     * 1. Liste des salles avec statistiques et compte d'agents.
     */
    public function index()
    {
        try {
            // Statistiques globales optimisées
            $statsRaw = Salle::selectRaw('
                COUNT(*) as total, 
                SUM(capacite) as capacite_totale, 
                SUM(places_occupees) as total_occupants,
                SUM(CASE WHEN statut = "Maintenance" THEN 1 ELSE 0 END) as maintenance
            ')->first();

            $stats = [
                'total'           => $statsRaw->total ?? 0,
                'places_libres'   => max(0, ($statsRaw->capacite_totale ?? 0) - ($statsRaw->total_occupants ?? 0)),
                'total_occupants' => $statsRaw->total_occupants ?? 0,
                'maintenance'     => $statsRaw->maintenance ?? 0,
            ];

            // Eager loading pour éviter le problème N+1
            $salles = Salle::with(['agents'])
                ->withCount('agents')
                ->orderBy('nom', 'asc')
                ->paginate(15);

            return view('gestion.salles.index', compact('stats', 'salles'));

        } catch (\Exception $e) {
            Log::error("Erreur Index Salle: " . $e->getMessage());
            $salles = new LengthAwarePaginator([], 0, 15);
            return view('gestion.salles.index', [
                'stats' => ['total' => 0, 'places_libres' => 0, 'total_occupants' => 0, 'maintenance' => 0],
                'salles' => $salles
            ])->with('error', 'Erreur de chargement des données.');
        }
    }

    /**
     * 2. Détails d'une salle.
     */
    public function show($id)
    {
        try {
            $salle = Salle::with(['agents', 'visites' => function($q) {
                $q->where('statut', 'en_cours')->with('visiteur');
            }])->findOrFail($id);
            
            return view('gestion.salles.show', compact('salle'));
        } catch (\Exception $e) {
            // Correction : Utilisation de salles.index (nommé via ->names('salles') dans web.php)
            return redirect()->route('salles.index')->with('error', 'Salle introuvable.');
        }
    }

    /**
     * 3. Stocker une nouvelle salle.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'      => 'required|string|max:255|unique:salles,nom',
            'etage'    => 'required|string|max:50',
            'capacite' => 'required|integer|min:1',
        ]);

        try {
            Salle::create([
                'nom'             => strtoupper($validated['nom']),
                'etage'           => $validated['etage'],
                'capacite'        => $validated['capacite'],
                'places_occupees' => 0,
                'statut'          => 'Libre',
            ]);

            return redirect()->route('salles.index')->with('success', 'La salle a été créée avec succès.');

        } catch (\Exception $e) {
            Log::error("Erreur Store Salle: " . $e->getMessage());
            return redirect()->back()->with('error', 'Échec de la création.')->withInput();
        }
    }

    /**
     * 4. Exporter le répertoire complet en PDF.
     */
    public function exportGlobalPDF()
    {
        try {
            $salles = Salle::with('agents')->withCount('agents')->get();
            $date = Carbon::now()->format('d/m/Y H:i');

            $pdf = Pdf::loadView('gestion.salles.pdf_global', compact('salles', 'date'))
                      ->setPaper('a4', 'landscape');

            return $pdf->download("repertoire_salles_fcpb_" . date('Ymd') . ".pdf");
        } catch (\Exception $e) {
            Log::error("Erreur PDF Global: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur lors de la génération du répertoire PDF.");
        }
    }

    /**
     * 5. Exporter les occupants d'une salle précise (Fiche d'occupation).
     */
    public function exporterPDF($id)
    {
        try {
            $salle = Salle::with(['agents'])->findOrFail($id);
            
            $occupants = Visite::where('salle_id', $id)
                ->where('statut', 'en_cours')
                ->with('visiteur')
                ->get();

            $date = Carbon::now()->format('d/m/Y H:i');

            $pdf = Pdf::loadView('gestion.salles.pdf_export', compact('salle', 'occupants', 'date'));

            return $pdf->download("fiche_occupation_{$salle->nom}.pdf");
        } catch (\Exception $e) {
            Log::error("Erreur PDF Individuel: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur lors de la génération du PDF.");
        }
    }

    /**
     * 6. Mettre à jour le statut manuellement.
     */
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|string|in:Libre,Occupée,Maintenance,Partielle'
        ]);

        try {
            $salle = Salle::findOrFail($id);
            
            DB::transaction(function() use ($salle, $request) {
                $updateData = ['statut' => $request->statut];

                if ($request->statut === 'Maintenance') {
                    $updateData['places_occupees'] = 0;
                    // Annulation des visites en cours
                    Visite::where('salle_id', $salle->id)
                          ->where('statut', 'en_cours')
                          ->update([
                              'statut' => 'annulee', 
                              'heure_sortie' => now()
                          ]);
                }

                $salle->update($updateData);
            });

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => "Statut mis à jour."]);
            }

            return redirect()->back()->with('success', 'Statut de la salle mis à jour.');
        } catch (\Exception $e) {
            Log::error("Erreur Update Statut: " . $e->getMessage());
            return $request->ajax() 
                ? response()->json(['success' => false, 'message' => "Erreur technique"], 500)
                : redirect()->back()->with('error', "Erreur lors de la mise à jour.");
        }
    }

    /**
     * 7. Forcer la libération complète (Réinitialisation).
     */
    public function forcerLiberation($id)
    {
        try {
            $salle = Salle::findOrFail($id);
            
            DB::transaction(function() use ($salle) {
                $salle->update([
                    'places_occupees' => 0,
                    'statut' => 'Libre'
                ]);
                
                Visite::where('salle_id', $salle->id)
                    ->where('statut', 'en_cours')
                    ->update([
                        'statut' => 'terminee',
                        'heure_sortie' => now()
                    ]);
            });

            return redirect()->back()->with('success', "La salle {$salle->nom} a été réinitialisée.");
        } catch (\Exception $e) {
            Log::error("Erreur Forcer Libération: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur lors de la réinitialisation.");
        }
    }

    /**
     * 8. Suppression sécurisée.
     */
    public function destroy($id)
    {
        try {
            $salle = Salle::findOrFail($id);
            
            // Sécurité : interdire la suppression si la salle est utilisée
            if ($salle->places_occupees > 0 || $salle->agents()->count() > 0) {
                return redirect()->back()->with('error', 'Action impossible : la salle est occupée ou contient des agents.');
            }

            $salle->delete();
            return redirect()->route('salles.index')->with('success', 'Salle supprimée.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la suppression.');
        }
    }
}