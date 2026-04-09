<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Direction;
use App\Models\Agent; 
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    /**
     * Affiche la liste des services.
     */
    public function index()
    {
        $services = Service::with(['direction', 'agent'])->get();
        return view('services.index', compact('services'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $directions = Direction::orderBy('nom')->get();
        
        // CORRECTION : L'erreur SQL 1054 indique que 'name' n'existe pas dans la table 'agents'.
        // On utilise donc 'nom_complet' qui est le champ réel de votre table Agents.
        $agents = Agent::orderBy('nom_complet', 'asc')->get(); 
        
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
            'nom.unique'            => 'Ce service est déjà enregistré dans le système.',
            'direction_id.required' => 'La direction parente est obligatoire.'
        ]);

        try {
            Service::create($data);
            return redirect()->route('services.index')
                ->with('success', 'Le service a été créé avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur Store Service: " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur lors de la création du service.');
        }
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(Service $service)
    {
        $directions = Direction::orderBy('nom')->get();
        
        // CORRECTION : Utilisation de 'nom_complet' pour correspondre à la structure SQL
        $agents = Agent::orderBy('nom_complet', 'asc')->get();
        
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
            'nom.unique' => 'Ce nom de service est déjà utilisé par un autre enregistrement.'
        ]);

        try {
            $service->update($data);
            return redirect()->route('services.index')
                ->with('success', 'Le service a été mis à jour avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur Update Service ID {$service->id}: " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * Supprime un service.
     */
    public function destroy(Service $service)
    {
        try {
            // SÉCURITÉ : Vérification si le service est vide
            if ($service->agents && $service->agents()->exists()) {
                return redirect()->route('services.index')
                    ->with('error', 'Impossible de supprimer : ce service contient encore des agents actifs.');
            }

            $service->delete();
            return redirect()->route('services.index')->with('success', 'Service supprimé avec succès.');
            
        } catch (\Exception $e) {
            Log::error("Erreur Delete Service ID {$service->id}: " . $e->getMessage());
            return redirect()->route('services.index')->with('error', 'Une erreur technique empêche la suppression.');
        }
    }
}