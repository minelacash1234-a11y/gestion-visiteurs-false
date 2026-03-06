<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\Entite;
use Illuminate\Http\Request;

class DirectionController extends Controller
{
    public function index()
    {
        // Récupération optimisée avec la relation entite
        $directions = Direction::with('entite')->get();
        return view('directions.index', compact('directions'));
    }

    public function create()
    {
        $entites = Entite::all();
        return view('directions.create', compact('entites'));
    }

    public function store(Request $request)
    {
        // Validation utilisant les noms réels de la DB vus dans Tinker
        $data = $request->validate([
            'entite_id'                => 'required|exists:entites,id',
            'nom'                      => 'required|string|max:255',
            'chef_direction_nom'       => 'nullable|string|max:255',
            'chef_direction_email'     => 'nullable|email|max:255', 
            'etage'                    => 'nullable|string|max:100',
            'bureau_nom'               => 'nullable|string|max:100',
        ]);

        Direction::create($data);

        return redirect()->route('directions.index')
            ->with('success', 'La direction a été ajoutée avec succès.');
    }

    public function edit(Direction $direction)
    {
        $entites = Entite::all();
        return view('directions.edit', compact('direction', 'entites'));
    }

    public function update(Request $request, Direction $direction)
    {
        // Mise à jour de tous les champs sans rien oublier
        $data = $request->validate([
            'entite_id'                => 'required|exists:entites,id',
            'nom'                      => 'required|string|max:255',
            'chef_direction_nom'       => 'nullable|string|max:255',
            'chef_direction_email'     => 'nullable|email|max:255',
            'etage'                    => 'nullable|string|max:100',
            'bureau_nom'               => 'nullable|string|max:100',
        ]);

        $direction->update($data);

        return redirect()->route('directions.index')
            ->with('success', 'La direction a été mise à jour avec succès.');
    }

    public function destroy(Direction $direction)
    {
        $direction->delete();
        return redirect()->route('directions.index')
            ->with('success', 'La direction a été supprimée.');
    }
}