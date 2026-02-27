<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Direction;
use App\Models\Agent; 
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        // On charge les relations pour éviter les requêtes inutiles (Eager Loading)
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
            'nom'          => 'required|string|max:255|unique:services,nom',
            
            /**
             * CORRECTION CRITIQUE : 
             * On change 'required' en 'nullable' pour permettre la création 
             * du service AVANT l'agent (brise la boucle infinie).
             */
            'agent_id'     => 'nullable|exists:agents,id', 
        ], [
            'nom.unique'   => 'Ce service est déjà enregistré dans le système.'
        ]);

        Service::create($data);
        
        return redirect()->route('services.index')->with('success', 'Service créé avec succès. Vous pouvez maintenant y affecter des agents.');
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
            'nom'          => [
                'required', 
                'string', 
                'max:255', 
                Rule::unique('services')->ignore($service->id)
            ],
            // Également nullable ici pour permettre de retirer un chef de service si besoin
            'agent_id'     => 'nullable|exists:agents,id',
        ], [
            'nom.unique'   => 'Ce nom de service est déjà utilisé par un autre enregistrement.'
        ]);

        $service->update($data);
        
        return redirect()->route('services.index')->with('success', 'Service mis à jour avec succès.');
    }

    public function destroy(Service $service)
    {
        // Optionnel : vérifier si des agents sont encore rattachés avant de supprimer
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service supprimé.');
    }
}