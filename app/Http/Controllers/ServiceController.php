<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Direction;
use App\Models\Agent; // Ajouté pour lier les chefs de service
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        // On charge aussi l'agent pour afficher le nom du chef dans la liste
        $services = Service::with(['direction.entite', 'agent'])->get();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $directions = Direction::all();
        // On récupère tous les agents pour pouvoir les désigner comme Chef de Service
        $agents = Agent::all(); 
        return view('services.create', compact('directions', 'agents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            'nom'          => 'required|string|max:255',
            'agent_id'     => 'required|exists:agents,id', // Remplace les anciens champs email, tel, bureau, etage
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
            'nom'          => 'required|string|max:255',
            'agent_id'     => 'required|exists:agents,id',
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