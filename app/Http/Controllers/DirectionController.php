<?php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\Entite;
use Illuminate\Http\Request;

class DirectionController extends Controller
{
    public function index()
    {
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
        $data = $request->validate([
            'entite_id' => 'required|exists:entites,id',
            'nom' => 'required|string',
            'chef_direction_nom' => 'nullable|string',
            'chef_direction_email' => 'nullable|email', // Pour le fichier rendez_vous_notification [cite: 2026-02-09]
            'chef_direction_telephone' => 'nullable|string',
            'bureau_nom' => 'nullable|string',
            'etage' => 'nullable|string',
        ]);

        Direction::create($data);
        return redirect()->route('directions.index')->with('success', 'Direction créée.');
    }

    public function edit(Direction $direction)
    {
        $entites = Entite::all();
        return view('directions.edit', compact('direction', 'entites'));
    }

    public function update(Request $request, Direction $direction)
    {
        $data = $request->validate([
            'entite_id' => 'required',
            'nom' => 'required',
            'chef_direction_email' => 'nullable|email'
        ]);
        $direction->update($data);
        return redirect()->route('directions.index')->with('success', 'Direction mise à jour.');
    }

    public function destroy(Direction $direction)
    {
        $direction->delete();
        return redirect()->route('directions.index')->with('success', 'Direction supprimée.');
    }
}