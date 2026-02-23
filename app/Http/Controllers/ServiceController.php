<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Direction;
use App\Models\Agent; 
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Ajouté pour gérer l'exception de l'update

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['direction.entite', 'agent'])->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $directions = Direction::all();
        $agents = Agent::all(); 
        return view('services.create', compact('directions', 'agents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            // Ajout de unique:services pour éviter l'erreur SQL Duplicate Entry
            'nom'          => 'required|string|max:255|unique:services,nom',
            'agent_id'     => 'required|exists:agents,id', 
        ], [
            'nom.unique'   => 'Ce service est déjà enregistré dans le système.'
        ]);

        Service::create($data);
        
        return redirect()->route('services.index')->with('success', 'Service créé avec succès.');
    }

    public function edit(Service $service)
    {
        $directions = Direction::all();
        $agents = Agent::all();
        return view('services.edit', compact('service', 'directions', 'agents'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            // On vérifie l'unicité mais on ignore le service actuel (indispensable pour l'update)
            'nom'          => [
                'required', 
                'string', 
                'max:255', 
                Rule::unique('services')->ignore($service->id)
            ],
            'agent_id'     => 'required|exists:agents,id',
        ], [
            'nom.unique'   => 'Ce nom de service est déjà utilisé par un autre enregistrement.'
        ]);

        $service->update($data);
        
        return redirect()->route('services.index')->with('success', 'Service mis à jour.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service supprimé.');
    }
}