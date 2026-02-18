<?php

namespace App\Http\Controllers;

use App\Models\Entite;
use Illuminate\Http\Request;

class EntiteController extends Controller
{
    /**
     * Affiche la liste des entités.
     */
    public function index()
    {
        // Optimisation : on charge le compte des directions pour éviter des requêtes SQL en boucle (N+1)
        // La numérotation commencera à 1 dans la vue via $loop->iteration [cite: 2026-01-31]
        $entites = Entite::withCount('directions')->get();
        
        return view('entites.index', compact('entites'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        return view('entites.create');
    }

    /**
     * Enregistrement d'une nouvelle entité.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'     => 'required|string|max:255|unique:entites,nom', // Unicité pour éviter les doublons
            'code'    => 'nullable|string|max:50', 
            'adresse' => 'nullable|string'
        ]);
        
        Entite::create($data);
        
        return redirect()->route('entites.index')
            ->with('success', 'L\'entité a été créée avec succès.');
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(Entite $entite)
    {
        // Utilise le Route Model Binding (Entite $entite) pour charger automatiquement l'objet
        return view('entites.edit', compact('entite'));
    }

    /**
     * Mise à jour de l'entité.
     */
    public function update(Request $request, Entite $entite)
    {
        $data = $request->validate([
            'nom'     => 'required|string|max:255|unique:entites,nom,' . $entite->id, // Unicité sauf pour elle-même
            'code'    => 'nullable|string|max:50', 
            'adresse' => 'nullable|string'
        ]);
        
        $entite->update($data);
        
        return redirect()->route('entites.index')
            ->with('success', 'L\'entité a été mise à jour avec succès.');
    }

    /**
     * Suppression de l'entité.
     */
    public function destroy(Entite $entite)
    {
        // Sécurité : Vérifier si l'entité possède des directions rattachées
        if ($entite->directions()->count() > 0) {
            return redirect()->route('entites.index')
                ->with('error', 'Impossible de supprimer : cette entité possède des directions actives.');
        }

        $entite->delete();
        
        return redirect()->route('entites.index')
            ->with('success', 'L\'entité a été supprimée avec succès.');
    }
}