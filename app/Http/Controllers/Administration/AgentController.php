<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\{Agent, Salle, Service};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Mail, Storage, Log, DB};
use Illuminate\Support\Str;
use App\Mail\WelcomeAgentMail;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AgentController extends Controller
{
    /**
     * 1. Liste des agents avec statistiques.
     */
    public function index()
    {
        $agents = Agent::with(['salle', 'service'])->latest()->paginate(10);

        // Injection de l'étage pour l'affichage
        $agents->getCollection()->transform(function ($agent) {
            $agent->etage_nom = ($agent->salle && !empty($agent->salle->etage)) 
                                ? $agent->salle->etage 
                                : 'RDC';
            return $agent;
        });

        $salles = Salle::orderBy('nom')->get(); 
        $services = Service::orderBy('nom')->get(); 
        
        $stats = [
            'total'          => Agent::count(),
            'actifs'         => Agent::where('statut', 'Actif')->count(),
            'services_count' => Service::count()
        ];

        return view('administration.agents.index', compact('agents', 'salles', 'services', 'stats'));
    }

    /**
     * 2. Enregistrement d'un nouvel agent.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'nullable|email|unique:agents,email',
            'telephone'   => 'required|string|max:20|unique:agents,telephone',
            'fonction'    => 'required|string|max:255',
            'service_id'  => 'required|exists:services,id', 
            'salle_id'    => 'required|exists:salles,id', 
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'statut'      => 'required|in:Actif,Inactif',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // Génération du matricule (ex: FCPB-26-001)
                $year = date('y'); 
                $lastAgent = Agent::where('matricule', 'like', "FCPB-$year-%")
                                  ->orderByRaw('CAST(SUBSTRING_INDEX(matricule, "-", -1) AS UNSIGNED) DESC')
                                  ->lockForUpdate()
                                  ->first();
                
                $nextNumber = $lastAgent ? (int)Str::afterLast($lastAgent->matricule, '-') + 1 : 1;
                $validated['matricule'] = "FCPB-$year-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                // Valeurs par défaut
                $validated['role'] = 'Agent standard'; 
                $validated['disponible'] = true;
                $validated['email'] = $request->filled('email') ? Str::lower($request->email) : null;

                if ($request->hasFile('photo')) {
                    $validated['photo'] = $this->uploadPhoto($request->file('photo'));
                }

                $agent = Agent::create($validated);

                if ($agent->email) {
                    $this->sendWelcomeEmail($agent);
                }

                return redirect()->route('agents.index')->with('success', "L'agent {$agent->nom_complet} a été enregistré avec succès.");
            });
        } catch (\Exception $e) {
            Log::error("Erreur store agent: " . $e->getMessage());
            return back()->withInput()->withErrors(['error' => "Erreur lors de l'enregistrement : " . $e->getMessage()]);
        }
    }

    /**
     * AJAX : Récupération des détails d'un agent pour le remplissage auto du formulaire RDV.
     * Cette méthode répond à votre besoin de charger l'Email, le Bureau et l'Étage.
     */
    public function getDetails(Agent $agent)
    {
        // On charge la salle pour avoir le nom du bureau et l'étage
        return response()->json($agent->load(['salle', 'service']));
    }

    /**
     * 3. Mise à jour.
     */
    public function update(Request $request, Agent $agent)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'nullable|email|unique:agents,email,'.$agent->id,
            'telephone'   => 'required|string|max:20|unique:agents,telephone,'.$agent->id,
            'fonction'    => 'required|string|max:255',
            'service_id'  => 'required|exists:services,id', 
            'salle_id'    => 'required|exists:salles,id', 
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'statut'      => 'required|in:Actif,Inactif',
        ]);

        if ($request->hasFile('photo')) {
            if ($agent->photo) Storage::disk('public')->delete($agent->photo);
            $validated['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        $agent->update($validated);
        return redirect()->route('agents.index')->with('success', "Le profil de {$agent->nom_complet} a été mis à jour.");
    }

    /**
     * 4. Suppression.
     */
    public function destroy(Agent $agent)
    {
        if ($agent->visites()->exists() || $agent->rendezVous()->exists()) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Impossible de supprimer : cet agent possède un historique de visites ou de rendez-vous.'
            ], 422);
        }

        if ($agent->photo) Storage::disk('public')->delete($agent->photo);
        $agent->delete();
        
        return response()->json(['status' => 'success', 'message' => 'L\'agent a été supprimé du répertoire.']);
    }

    /**
     * Optimisation de l'image (400x400) pour éviter les lenteurs de chargement.
     */
    private function uploadPhoto($file) {
        $filename = 'agent_' . time() . '.' . $file->getClientOriginalExtension();
        $path = 'agents/photos/' . $filename;
        
        $manager = new ImageManager(new Driver());
        $img = $manager->read($file->getRealPath())->cover(400, 400);
        
        Storage::disk('public')->put($path, (string)$img->encode());
        return $path;
    }

    private function sendWelcomeEmail($agent) {
        try {
            $tempPassword = Str::random(10);
            Mail::to($agent->email)->send(new WelcomeAgentMail($agent, $tempPassword));
        } catch (\Exception $e) {
            Log::warning("Échec de l'envoi de l'email de bienvenue à {$agent->email}: " . $e->getMessage());
        }
    }
}