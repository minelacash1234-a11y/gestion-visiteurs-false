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
     * Messages de validation personnalisés
     */
    protected $messages = [
        'nom_complet.required' => 'Le nom complet de l\'agent est obligatoire.',
        'email.email'          => 'Veuillez saisir une adresse email valide.',
        'email.unique'         => 'Désolé, cette adresse email est déjà attribuée à un autre agent.',
        'telephone.required'   => 'Le numéro de téléphone est indispensable.',
        'telephone.unique'     => 'Ce numéro de téléphone est déjà enregistré.',
        'fonction.required'    => 'La fonction de l\'agent doit être précisée.',
        'service_id.required'  => 'Veuillez sélectionner le service de l\'agent.',
        'salle_id.required'    => 'Vous devez attribuer un bureau à cet agent.',
        'photo.image'          => 'Le fichier doit être une image (JPG, PNG, WEBP).',
        'photo.max'            => 'La photo est trop lourde (Max: 2 Mo).',
        'statut.required'      => 'Veuillez définir le statut (Actif/Inactif).',
    ];

    public function index()
    {
        // Récupération des agents (Numérotation commençant à 1)
        $agents = Agent::with(['salle', 'service'])->latest()->paginate(10);

        $services = Service::orderBy('nom', 'asc')->get();
        $salles = Salle::orderBy('nom', 'asc')->get(); 
        
        $stats = [
            'total'          => Agent::count(),
            'actifs'         => Agent::where('statut', 'Actif')->count(),
            'services_count' => Service::count()
        ];

        return view('administration.agents.index', compact('agents', 'salles', 'services', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'nullable|email|unique:agents,email',
            'telephone'   => 'required|string|max:20|unique:agents,telephone',
            'fonction'    => 'required|string|max:255',
            'service_id'  => 'required|exists:services,id', 
            'salle_id'    => 'required|exists:salles,id', 
            'photo'       => 'nullable|image|max:2048',
            'statut'      => 'required|in:Actif,Inactif',
        ], $this->messages);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // Règle : Matricule FCPB-Année-00X (Commence à 1)
                $year = date('Y'); 
                $lastAgent = Agent::where('matricule', 'like', "FCPB-$year-%")
                                  ->orderByRaw('CAST(SUBSTRING_INDEX(matricule, "-", -1) AS UNSIGNED) DESC')
                                  ->lockForUpdate()
                                  ->first();
                
                $nextNumber = $lastAgent ? (int)Str::afterLast($lastAgent->matricule, '-') + 1 : 1;
                $validated['matricule'] = "FCPB-$year-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                // --- GESTION DU MOT DE PASSE ---
                $plainPassword = Str::random(10); 
                $validated['password'] = bcrypt($plainPassword); // Stockage sécurisé dans XAMPP
                // -------------------------------

                $validated['role'] = 'Agent standard'; 
                $validated['disponible'] = true;
                $validated['email'] = $request->filled('email') ? Str::lower($request->email) : null;

                if ($request->hasFile('photo')) {
                    $validated['photo'] = $this->uploadPhoto($request->file('photo'));
                }

                $agent = Agent::create($validated);

                // MAIL DÉSACTIVÉ : On ne l'envoie pas, mais on a stocké le mot de passe
                /*
                if ($agent->email) {
                    $this->sendWelcomeEmail($agent, $plainPassword);
                }
                */

                // Retour avec le mot de passe en clair pour affichage unique à l'admin
                return redirect()->route('agents.index')->with('success', "Agent créé avec succès : {$agent->nom_complet}. Mot de passe généré : $plainPassword");
            });
        } catch (\Exception $e) {
            Log::error("Erreur store agent: " . $e->getMessage());
            return back()->withInput()->withErrors(['technique' => "Une erreur est survenue lors de la création."]);
        }
    }

    public function update(Request $request, Agent $agent)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'nullable|email|unique:agents,email,'.$agent->id,
            'telephone'   => 'required|string|max:20|unique:agents,telephone,'.$agent->id,
            'fonction'    => 'required|string|max:255',
            'service_id'  => 'required|exists:services,id', 
            'salle_id'    => 'required|exists:salles,id', 
            'photo'       => 'nullable|image|max:2048',
            'statut'      => 'required|in:Actif,Inactif',
        ], $this->messages);

        try {
            if ($request->hasFile('photo')) {
                if ($agent->photo && Storage::disk('public')->exists($agent->photo)) {
                    Storage::disk('public')->delete($agent->photo);
                }
                $validated['photo'] = $this->uploadPhoto($request->file('photo'));
            }

            $agent->update($validated);
            return redirect()->route('agents.index')->with('success', "Le profil de l'agent a été mis à jour.");
        } catch (\Exception $e) {
            Log::error("Erreur update agent: " . $e->getMessage());
            return back()->withInput()->withErrors(['technique' => "Erreur lors de la mise à jour."]);
        }
    }

    public function destroy($id)
    {
        try {
            $agent = Agent::findOrFail($id);
            if ($agent->photo && Storage::disk('public')->exists($agent->photo)) {
                Storage::disk('public')->delete($agent->photo);
            }
            $agent->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'L’agent a été supprimé du répertoire.'
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur suppression agent ID $id : " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur lors de la suppression.'
            ], 500);
        }
    }

    private function uploadPhoto($file) {
        $filename = 'agent_' . time() . '_' . Str::random(8) . '.webp';
        $path = 'agents/photos/' . $filename;
        $manager = new ImageManager(new Driver());
        $img = $manager->read($file->getRealPath())->cover(400, 400);
        $encoded = $img->toWebp(80);
        Storage::disk('public')->put($path, $encoded);
        return $path;
    }

    private function sendWelcomeEmail($agent, $tempPassword = null) {
        try {
            $password = $tempPassword ?? Str::random(10);
            Mail::to($agent->email)->send(new WelcomeAgentMail($agent, $password));
        } catch (\Exception $e) {
            Log::warning("Email non envoyé à {$agent->email} : " . $e->getMessage());
        }
    }
}