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
            $statsRaw = Salle::selectRaw('
                COUNT(*) as total, 
                SUM(capacite) as capacite_totale, 
                SUM(places_occupees) as total_occupants,
                SUM(CASE WHEN statut = "Maintenance" THEN 1 ELSE 0 END) as maintenance
            ')->first();

            $stats = [
                'total'           => (int)($statsRaw->total ?? 0),
                'places_libres'   => max(0, (int)($statsRaw->capacite_totale ?? 0) - (int)($statsRaw->total_occupants ?? 0)),
                'total_occupants' => (int)($statsRaw->total_occupants ?? 0),
                'maintenance'     => (int)($statsRaw->maintenance ?? 0),
            ];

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
            Log::error("Erreur Show Salle ID $id: " . $e->getMessage());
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
            $salles = Salle::with('agents')->withCount('agents')->orderBy('nom', 'asc')->get();
            $date = Carbon::now()->format('d/m/Y H:i');

            $pdf = Pdf::loadView('gestion.salles.pdf_global', compact('salles', 'date'))
                      ->setPaper('a4', 'landscape')
                      ->setOption('defaultFont', 'sans-serif');

            return $pdf->download("repertoire_salles_fcpb_" . now()->format('Ymd_Hi') . ".pdf");
        } catch (\Exception $e) {
            Log::error("Erreur PDF Global: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur lors de la génération du répertoire PDF.");
        }
    }

    /**
     * 5. Exporter les occupants d'une salle précise (Fiche individuelle).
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

            $pdf = Pdf::loadView('gestion.salles.pdf_export', compact('salle', 'occupants', 'date'))
                      ->setPaper('a4', 'portrait');

            return $pdf->download("fiche_occupation_{$salle->nom}.pdf");
        } catch (\Exception $e) {
            Log::error("Erreur PDF Individuel ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur lors de la génération du PDF.");
        }
    }

    /**
     * 6. Mettre à jour le statut.
     */
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|string|in:Libre,Occupée,Maintenance,Partielle'
        ]);

        try {
            $salle = Salle::findOrFail($id);
            
            DB::transaction(function() use ($salle, $request) {
                $statutSaisi = $request->statut;
                $statutFinal = ($statutSaisi === 'Partielle') ? 'Partiellement Occupée' : $statutSaisi;

                $updateData = ['statut' => $statutFinal];

                if ($statutSaisi === 'Maintenance' || $statutSaisi === 'Libre') {
                    $updateData['places_occupees'] = 0;
                    Visite::where('salle_id', $salle->id)
                          ->where('statut', 'en_cours')
                          ->update([
                              'statut' => ($statutSaisi === 'Maintenance' ? 'annulee' : 'terminee'), 
                              'heure_sortie' => now()
                          ]);
                }
                $salle->update($updateData);
            });

            return redirect()->back()->with('success', 'Statut de la salle mis à jour.');
        } catch (\Exception $e) {
            Log::error("Erreur Update Statut ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur lors de la mise à jour.");
        }
    }

    /**
     * 7. Réinitialisation complète (Libération forcée).
     */
    public function forcerLiberation($id)
    {
        try {
            $salle = Salle::findOrFail($id);
            DB::transaction(function() use ($salle) {
                $salle->update(['places_occupees' => 0, 'statut' => 'Libre']);
                Visite::where('salle_id', $salle->id)->where('statut', 'en_cours')->update(['statut' => 'terminee', 'heure_sortie' => now()]);
            });
            return redirect()->back()->with('success', "La salle {$salle->nom} a été réinitialisée.");
        } catch (\Exception $e) {
            Log::error("Erreur Forcer Libération ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', "Erreur lors de la réinitialisation.");
        }
    }

    /**
     * 8. SUPPRESSION CORRIGÉE
     */
    public function destroy($id)
    {
        try {
            $salle = Salle::findOrFail($id);
            
            // On vérifie UNIQUEMENT s'il y a des visiteurs (places_occupees)
            // On autorise la suppression même s'il y a des agents (ils seront détachés)
            if ($salle->places_occupees > 0) {
                return redirect()->back()->with('error', 'Impossible : des visiteurs sont actuellement dans cette salle. Terminez les visites d\'abord.');
            }

            DB::transaction(function() use ($salle) {
                // ÉTAPE 1 : On détache les agents de cette salle pour ne pas bloquer la suppression
                // (On met leur salle_id à NULL dans la table agents)
                $salle->agents()->update(['salle_id' => null]);

                // ÉTAPE 2 : On supprime la salle
                $salle->delete();
            });

            return redirect()->route('salles.index')->with('success', 'La salle a été supprimée. Le personnel rattaché est désormais sans bureau.');
            
        } catch (\Exception $e) {
            Log::error("Erreur Delete Salle ID $id: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }
}