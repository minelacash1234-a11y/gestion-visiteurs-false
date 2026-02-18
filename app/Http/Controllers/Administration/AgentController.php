<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Salle;
use App\Models\Service; 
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
        $salles = Salle::orderBy('nom')->get();
        $services = Service::orderBy('nom')->get(); 
        
        $stats = [
            'total'          => Agent::count(),
            'actifs'         => Agent::where('statut', 'Actif')->count(),
            'disponibles'    => Agent::where('disponible', true)->count(),
            'services_count' => Service::count()
        ];

        // Rappel : La numérotation commence à 1 via $loop->iteration dans la vue [cite: 2026-01-31]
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
            'salle_id'    => 'nullable|exists:salles,id',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'role'        => 'required|string|max:255', 
            'statut'      => 'required|in:Actif,Inactif',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // --- MATRICULE SÉCURISÉ ---
                // La logique est aussi présente dans le boot du Model, mais ici on gère le verrouillage
                $year = date('y');
                $lastAgent = Agent::where('matricule', 'like', "FCPB-$year-%")
                                  ->orderByRaw('CAST(SUBSTRING_INDEX(matricule, "-", -1) AS UNSIGNED) DESC')
                                  ->lockForUpdate()
                                  ->first();
                
                $nextNumber = 1;
                if ($lastAgent) {
                    $parts = explode('-', $lastAgent->matricule);
                    $nextNumber = (int)end($parts) + 1;
                }
                $validated['matricule'] = "FCPB-$year-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                // --- GESTION PHOTO ---
                if ($request->hasFile('photo')) {
                    $file = $request->file('photo');
                    $filename = 'agent_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
                    $path = 'agents/photos/' . $filename;
                    
                    // Redimensionnement optimisé
                    $manager = new ImageManager(new Driver());
                    $img = $manager->read($file->getRealPath())->cover(400, 400);
                    
                    Storage::disk('public')->put($path, (string) $img->encodeByExtension($file->getClientOriginalExtension()));
                    $validated['photo'] = $path;
                }

                $validated['disponible'] = true;
                $validated['email'] = $request->filled('email') ? Str::lower($request->email) : null;

                $agent = Agent::create($validated);

                // Notification via WelcomeAgentMail [cite: 2026-02-09]
                if ($agent->email) {
                    try {
                        $tempPassword = Str::random(10);
                        // Utilise le fichier de notification : rendez_vous_notification.blade.php [cite: 2026-02-09]
                        Mail::to($agent->email)->send(new WelcomeAgentMail($agent, $tempPassword));
                    } catch (\Exception $e) {
                        Log::warning("Email de bienvenue non envoyé : " . $e->getMessage());
                    }
                }

                return $request->ajax() 
                    ? response()->json(['status' => 'success', 'message' => 'Agent enregistré avec succès.', 'agent' => $agent])
                    : redirect()->route('agents.index')->with('success', "L'agent {$agent->nom_complet} a été créé.");
            });
        } catch (\Exception $e) {
            Log::error("Erreur store agent: " . $e->getMessage());
            return $request->ajax()
                ? response()->json(['status' => 'error', 'message' => 'Erreur : ' . $e->getMessage()], 500)
                : back()->withInput()->with('error', "Une erreur est survenue lors de l'enregistrement.");
        }
    }

    /**
     * 3. Suppression (Correction de l'erreur "visites()" manquante)
     */
    public function destroy(Agent $agent)
    {
        try {
            // Utilisation de la relation définie dans le modèle pour vérifier les dépendances
            // Cela évite l'erreur Call to undefined method App\Models\Agent::visites()
            if ($agent->visites()->exists() || $agent->rendezVous()->exists()) {
                return response()->json([
                    'status' => 'error', 
                    'message' => 'Impossible de supprimer : cet agent est lié à des visites ou des rendez-vous.'
                ], 422);
            }

            // Nettoyage du stockage physique
            if ($agent->photo && Storage::disk('public')->exists($agent->photo)) {
                Storage::disk('public')->delete($agent->photo);
            }
            
            $agent->delete();

            return response()->json([
                'status' => 'success', 
                'message' => 'L\'agent a été supprimé avec succès.'
            ]);
            
        } catch (\Exception $e) {
            Log::error("Erreur suppression agent {$agent->id}: " . $e->getMessage());
            return response()->json([
                'status' => 'error', 
                'message' => 'Une erreur technique empêche la suppression.'
            ], 500);
        }
    }
}