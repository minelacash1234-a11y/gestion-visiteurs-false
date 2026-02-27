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
        'photo.image'          => 'Le fichier doit être une image (JPG, PNG).',
        'photo.max'            => 'La photo est trop lourde (Max: 2 Mo).',
        'statut.required'      => 'Veuillez définir le statut (Actif/Inactif).',
    ];

    public function index()
    {
        $agents = Agent::with(['salle', 'service'])->latest()->paginate(10);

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'nullable|email|unique:agents,email',
            'telephone'   => 'required|string|max:20|unique:agents,telephone',
            'fonction'    => 'required|string|max:255',
            'service_id'  => 'required|exists:services,id', 
            'salle_id'    => 'required|exists:salles,id', 
            'photo'       => 'nullable|image|max:2048', // OPTIONNELLE et limite 2Mo pour éviter Erreur 413
            'statut'      => 'required|in:Actif,Inactif',
        ], $this->messages);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // Règle 2026-01-31 : Numérotation à partir de 1
                $year = date('y'); 
                $lastAgent = Agent::where('matricule', 'like', "FCPB-$year-%")
                                  ->orderByRaw('CAST(SUBSTRING_INDEX(matricule, "-", -1) AS UNSIGNED) DESC')
                                  ->lockForUpdate()
                                  ->first();
                
                $nextNumber = $lastAgent ? (int)Str::afterLast($lastAgent->matricule, '-') + 1 : 1;
                $validated['matricule'] = "FCPB-$year-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                $validated['role'] = 'Agent standard'; 
                $validated['disponible'] = true;
                $validated['email'] = $request->filled('email') ? Str::lower($request->email) : null;

                // On initialise la photo à null si aucun fichier n'est envoyé
                $validated['photo'] = null;
                if ($request->hasFile('photo')) {
                    $validated['photo'] = $this->uploadPhoto($request->file('photo'));
                }

                $agent = Agent::create($validated);

                if ($agent->email) {
                    $this->sendWelcomeEmail($agent);
                }

                return redirect()->route('agents.index')->with('success', "Agent {$agent->nom_complet} créé avec succès ({$agent->matricule}).");
            });
        } catch (\Exception $e) {
            Log::error("Erreur store agent: " . $e->getMessage());
            return back()->withInput()->withErrors(['technique' => "Erreur technique lors de l'enregistrement : " . $e->getMessage()]);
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

        if ($request->hasFile('photo')) {
            if ($agent->photo) Storage::disk('public')->delete($agent->photo);
            $validated['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        $agent->update($validated);
        return redirect()->route('agents.index')->with('success', "Le profil de {$agent->nom_complet} a été mis à jour.");
    }

    public function destroy($id)
    {
        try {
            $agent = Agent::findOrFail($id);
            if ($agent->photo) {
                Storage::disk('public')->delete($agent->photo);
            }
            $agent->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'L’agent a été retiré du personnel avec succès.'
            ]);
        } catch (\Exception $e) {
            Log::error("Erreur suppression agent ID $id : " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Impossible de supprimer cet agent.'
            ], 500);
        }
    }

    private function uploadPhoto($file) {
        // Enregistrement en .webp pour optimiser le stockage FCPB
        $filename = 'agent_' . time() . '_' . Str::random(5) . '.webp';
        $path = 'agents/photos/' . $filename;
        
        $manager = new ImageManager(new Driver());
        $img = $manager->read($file->getRealPath())->cover(400, 400);
        
        Storage::disk('public')->put($path, (string)$img->toWebp(80));
        return $path;
    }

    private function sendWelcomeEmail($agent) {
        try {
            $tempPassword = Str::random(10);
            Mail::to($agent->email)->send(new WelcomeAgentMail($agent, $tempPassword));
        } catch (\Exception $e) {
            Log::warning("Email non envoyé : " . $e->getMessage());
        }
    }
}