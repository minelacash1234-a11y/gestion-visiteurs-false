<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    /**
     * 1. Affiche la liste du stock de badges.
     */
    public function index()
    {
        $badges = Badge::orderBy('code')->get();
        
        $stats = [
            'total'      => Badge::count(),
            'disponible' => Badge::where('statut', 'disponible')->count(),
            'occupe'     => Badge::where('statut', 'occupe')->count(),
            'alerte'     => Badge::whereIn('statut', ['perdu', 'defectueux'])->count(),
        ];

        return view('gestion.badges.index', compact('badges', 'stats'));
    }

    /**
     * 2. Enregistre un nouveau badge dans le stock.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:badges,code|max:50',
            'type' => 'required|string',
            'description' => 'nullable|string|max:255',
        ]);

        Badge::create([
            'code'   => strtoupper($request->code),
            'type'   => $request->type,
            'statut' => 'disponible',
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Badge ajouté au stock avec succès.');
    }

    /**
     * 3. Méthode spécifique pour mettre à jour UNIQUEMENT le statut.
     * C'est cette méthode qui correspond à la route badges.updateStatut.
     */
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:disponible,perdu,defectueux',
        ]);

        $badge = Badge::findOrFail($id);
        
        // Sécurité : Un badge occupé ne peut pas devenir disponible ici
        if ($badge->statut === 'occupe' && $request->statut === 'disponible') {
            return redirect()->back()->with('error', 'Un badge occupé doit être libéré via la fin d\'une visite.');
        }

        $badge->update(['statut' => $request->statut]);

        return redirect()->back()->with('success', 'Statut du badge mis à jour.');
    }

    /**
     * 4. Mise à jour complète (via formulaire d'édition standard).
     */
    public function update(Request $request, Badge $badge)
    {
        $request->validate([
            'code'   => 'required|string|max:50|unique:badges,code,' . $badge->id,
            'statut' => 'required|in:disponible,occupe,perdu,defectueux',
            'type'   => 'required|string',
        ]);

        if ($badge->statut === 'occupe' && $request->statut === 'disponible') {
            return redirect()->back()->with('error', 'Action impossible : le badge est en cours d\'utilisation.');
        }

        $badge->update($request->all());

        return redirect()->route('badges.index')->with('success', 'Badge mis à jour avec succès.');
    }

    /**
     * 5. Supprime un badge du stock.
     */
    public function destroy(Badge $badge)
    {
        if ($badge->statut === 'occupe') {
            return redirect()->back()->with('error', 'Impossible de supprimer un badge en cours d\'utilisation.');
        }

        $badge->delete();
        return redirect()->back()->with('success', 'Badge supprimé du stock.');
    }
}