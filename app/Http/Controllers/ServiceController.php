<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Direction;
use App\Models\Agent; 
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    /**
     * Affiche la liste des services.
     */
    public function index()
    {
        $services = Service::with(['direction.entite', 'agent'])->get();
        return view('services.index', compact('services'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $directions = Direction::orderBy('nom')->get();
        
        // CORRECTION : On trie par 'nom_complet' (ou 'id' si la colonne est générée dynamiquement)
        // Si votre base de données n'a pas non plus 'nom_complet', utilisez 'id'
        $agents = Agent::orderBy('nom_complet')->get(); 
        
        return view('services.create', compact('directions', 'agents'));
    }

    /**
     * Enregistre un nouveau service.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            'nom'          => 'required|string|max:255|unique:services,nom',
            'agent_id'     => 'nullable|exists:agents,id', 
        ], [
            'nom.unique'   => 'Ce service est déjà enregistré dans le système.',
            'direction_id.required' => 'La direction parente est obligatoire.'
        ]);

        try {
            Service::create($data);
            return redirect()->route('services.index')
                ->with('success', 'Le service a été créé avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la création.');
        }
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(Service $service)
    {
        $directions = Direction::orderBy('nom')->get();
        
        // CORRECTION : Utilisation de 'nom_complet' pour le tri
        $agents = Agent::orderBy('nom_complet')->get();
        
        return view('services.edit', compact('service', 'directions', 'agents'));
    }

    /**
     * Met à jour le service.
     */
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
            'agent_id'     => 'nullable|exists:agents,id',
        ], [
            'nom.unique'   => 'Ce nom de service est déjà utilisé par un autre enregistrement.'
        ]);

        try {
            $service->update($data);
            return redirect()->route('services.index')
                ->with('success', 'Le service a été mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * Supprime un service.
     */
    public function destroy(Service $service)
    {
        /** * SÉCURITÉ : On vérifie si des agents appartiennent à ce service.
         * Note : Assurez-vous que la relation 'agents' est définie dans le modèle Service.
         * Si vous n'avez pas encore défini cette relation, commentez ce bloc 'if'.
         */
        if ($service->relationLoaded('agents') && $service->agents()->exists()) {
            return redirect()->route('services.index')
                ->with('error', 'Impossible de supprimer : ce service contient encore des agents.');
        }

        try {
            $service->delete();
            return redirect()->route('services.index')->with('success', 'Service supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('services.index')->with('error', 'Erreur lors de la suppression.');
        }
    }
}