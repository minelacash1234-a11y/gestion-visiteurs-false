<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BadgeController extends Controller
{
    /**
     * 1. Affiche la liste du stock de badges avec statistiques.
     */
    public function index()
    {
        $badges = Badge::orderBy('code_badge')->get();
        
        $stats = [
            'total'      => Badge::count(),
            'disponible' => Badge::where('statut', 'disponible')->count(),
            'occupe'     => Badge::where('statut', 'occupe')->count(),
            'alerte'     => Badge::whereIn('statut', ['perdu', 'defectueux'])->count(),
        ];

        return view('badges.index', compact('badges', 'stats'));
    }

    /**
     * 2. Enregistre un nouveau badge dans le stock.
     */
    public function store(Request $request)
    {
        // On nettoie le code badge avant la validation (Espaces et Majuscules)
        $request->merge([
            'code_badge' => strtoupper(trim($request->code_badge))
        ]);

        // Validation avec messages personnalisés
        $validated = $request->validate([
            'code_badge'  => 'required|string|unique:badges,code_badge|max:50',
            'type'        => 'required|string|in:visiteur,prestataire,personnel',
            'description' => 'nullable|string|max:255',
        ], [
            'code_badge.unique'   => 'ERREUR : Le badge ' . $request->code_badge . ' existe déjà dans le stock.',
            'code_badge.required' => 'Le numéro du badge est obligatoire.',
            'type.required'       => 'Veuillez sélectionner un type de badge.',
        ]);

        try {
            Badge::create([
                'code_badge'  => $validated['code_badge'],
                'type'        => $validated['type'],
                'statut'      => 'disponible', // Toujours dispo à la création
                'description' => $validated['description'],
            ]);

            return redirect()->back()->with('success', 'Le badge ' . $validated['code_badge'] . ' a été ajouté avec succès.');
            
        } catch (\Exception $e) {
            Log::error("Erreur création badge : " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Impossible de créer le badge. Il est possible qu\'il existe déjà en base de données.');
        }
    }

    /**
     * 3. Méthode spécifique pour la déclaration de perte.
     */
    public function store_perte(Request $request)
    {
        $request->validate([
            'badge_id'    => 'required|exists:badges,id',
            'date_perte'  => 'required|date',
            'commentaire' => 'nullable|string|max:500',
        ]);

        $badge = Badge::findOrFail($request->badge_id);

        // Sécurité : Un badge occupé ne peut pas être déclaré perdu sans libérer le visiteur
        if ($badge->statut === 'occupe') {
            return redirect()->back()->with('error', 'Action impossible : Le badge ' . $badge->code_badge . ' est actuellement utilisé par un visiteur.');
        }

        $dateFormatted = date('d/m/Y', strtotime($request->date_perte));
        $nouvelleDescription = "PERDU le " . $dateFormatted . ($request->commentaire ? " (" . $request->commentaire . ")" : "");
        
        $badge->update([
            'statut' => 'perdu',
            'description' => $badge->description ? $badge->description . " | " . $nouvelleDescription : $nouvelleDescription
        ]);

        return redirect()->route('badges.index')->with('success', 'Le badge ' . $badge->code_badge . ' est désormais marqué comme PERDU.');
    }

    /**
     * 4. Mise à jour complète (Edition).
     */
    public function update(Request $request, $id)
    {
        $badge = Badge::findOrFail($id);

        // On prépare le code badge pour la validation d'unicité
        $request->merge([
            'code_badge' => strtoupper(trim($request->code_badge))
        ]);

        $request->validate([
            'code_badge' => 'required|string|max:50|unique:badges,code_badge,' . $badge->id,
            'statut'     => 'required|in:disponible,occupe,perdu,defectueux',
            'type'       => 'required|string',
            'description'=> 'nullable|string|max:255',
        ], [
            'code_badge.unique' => 'Ce numéro de badge (' . $request->code_badge . ') est déjà attribué à un autre badge.',
        ]);

        // Interdire le changement de statut si le badge est "occupe"
        if ($badge->statut === 'occupe' && $request->statut !== 'occupe') {
            return redirect()->back()->with('error', 'Modification refusée : Vous devez d\'abord enregistrer la SORTIE du visiteur portant ce badge.');
        }

        $badge->update([
            'code_badge'  => $request->code_badge,
            'statut'      => $request->statut,
            'type'        => $request->type,
            'description' => $request->description,
        ]);

        return redirect()->route('badges.index')->with('success', 'Badge ' . $badge->code_badge . ' mis à jour.');
    }

    /**
     * 5. Supprime un badge du stock.
     */
    public function destroy(Badge $badge)
    {
        if ($badge->statut === 'occupe') {
            return redirect()->back()->with('error', 'Suppression impossible : Le badge est actuellement en circulation.');
        }

        $code = $badge->code_badge;
        $badge->delete();

        return redirect()->back()->with('success', 'Le badge ' . $code . ' a été définitivement supprimé du stock.');
    }
}