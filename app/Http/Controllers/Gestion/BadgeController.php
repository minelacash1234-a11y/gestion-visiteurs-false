<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    /**
     * 1. Affiche la liste du stock de badges avec statistiques.
     */
    public function index()
    {
        // On récupère tous les badges triés par code
        $badges = Badge::orderBy('code_badge')->get();
        
        // Calcul des statistiques pour les cartes d'en-tête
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
        $request->validate([
            'code_badge'  => 'required|string|unique:badges,code_badge|max:50',
            'type'        => 'required|string',
            'description' => 'nullable|string|max:255',
        ]);

        Badge::create([
            'code_badge'  => strtoupper($request->code_badge),
            'type'        => $request->type,
            'statut'      => 'disponible', // Toujours disponible par défaut à la création
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Badge ajouté au stock avec succès.');
    }

    /**
     * 3. Méthode spécifique pour la déclaration de perte (via la modale).
     */
    public function store_perte(Request $request)
    {
        $request->validate([
            'badge_id'    => 'required|exists:badges,id',
            'date_perte'  => 'required|date',
            'commentaire' => 'nullable|string|max:500',
        ]);

        $badge = Badge::findOrFail($request->badge_id);

        // Sécurité : On ne déclare pas perdu un badge occupé sans passer par le retour de badge
        if ($badge->statut === 'occupe') {
            return redirect()->back()->with('error', 'Impossible de déclarer perdu un badge "Occupé" ici. Veuillez d\'abord libérer le visiteur.');
        }

        // Mise à jour manuelle pour éviter tout conflit de colonne
        $badge->statut = 'perdu';
        $dateFormatted = date('d/m/Y', strtotime($request->date_perte));
        $badge->description = ($badge->description ? $badge->description . " | " : "") . "Perte le " . $dateFormatted . " : " . $request->commentaire;
        
        $badge->save();

        return redirect()->route('badges.index')->with('success', 'Le badge ' . $badge->code_badge . ' a été marqué comme PERDU.');
    }

    /**
     * 4. Mise à jour rapide du statut (via le menu dropdown du tableau).
     */
    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:disponible,perdu,defectueux',
        ]);

        $badge = Badge::findOrFail($id);
        
        // Sécurité : Interdire le passage manuel si le badge est utilisé par un visiteur
        if ($badge->statut === 'occupe') {
            return redirect()->back()->with('error', 'Action impossible : ce badge est actuellement porté par un visiteur.');
        }

        $badge->statut = $request->statut;
        $badge->save();

        return redirect()->back()->with('success', 'Le statut du badge ' . $badge->code_badge . ' est désormais : ' . strtoupper($request->statut));
    }

    /**
     * 5. Mise à jour complète (via formulaire d'édition si nécessaire).
     */
    public function update(Request $request, $id)
    {
        $badge = Badge::findOrFail($id);

        $request->validate([
            'code_badge' => 'required|string|max:50|unique:badges,code_badge,' . $badge->id,
            'statut'     => 'required|in:disponible,occupe,perdu,defectueux',
            'type'       => 'required|string',
        ]);

        // Protection contre le changement de statut sauvage si occupé
        if ($badge->statut === 'occupe' && $request->statut !== 'occupe') {
            return redirect()->back()->with('error', 'Le badge est en cours d\'utilisation. Libérez le visiteur avant de changer le statut.');
        }

        // On n'utilise que les colonnes autorisées
        $badge->update($request->only(['code_badge', 'statut', 'type', 'description']));

        return redirect()->route('badges.index')->with('success', 'Matériel mis à jour avec succès.');
    }

    /**
     * 6. Supprime un badge du stock.
     */
    public function destroy(Badge $badge)
    {
        // Interdiction de supprimer du matériel en cours d'utilisation
        if ($badge->statut === 'occupe') {
            return redirect()->back()->with('error', 'Impossible de supprimer un badge en cours d\'utilisation par un visiteur.');
        }

        $badge->delete();
        return redirect()->back()->with('success', 'Le badge ' . $badge->code_badge . ' a été définitivement retiré de l\'inventaire.');
    }
}