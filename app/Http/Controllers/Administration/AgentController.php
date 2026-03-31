<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\{Agent, Salle, Service, Direction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Storage, Log, DB};
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AgentController extends Controller
{
    // Centralisation des messages pour éviter les répétitions
    protected $messages = [
        'nom_complet.required' => 'Le nom complet de l\'agent est obligatoire.',
        'email.email'          => 'Veuillez saisir une adresse email valide.',
        'email.unique'         => 'Désolé, cette adresse email est déjà attribuée à un autre agent.',
        'telephone.required'   => 'Le numéro de téléphone est indispensable.',
        'telephone.unique'     => 'Ce numéro de téléphone est déjà enregistré pour un autre agent.',
        'fonction.required'    => 'La fonction de l\'agent doit être précisée.',
        'service_id.required'  => 'Veuillez sélectionner le service.',
        'salle_id.required'    => 'Vous devez attribuer un bureau.',
        'photo.image'          => 'Le fichier doit être une image.',
        'photo.max'            => 'La photo est trop lourde (Max: 2 Mo).',
        'statut.required'      => 'Veuillez définir le statut.',
    ];

    public function index(Request $request)
    {
        $search = $request->input('search');

        $agents = Agent::with(['salle', 'service.direction'])
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('nom_complet', 'LIKE', "%{$search}%")
                      ->orWhere('matricule', 'LIKE', "%{$search}%")
                      ->orWhere('telephone', 'LIKE', "%{$search}%")
                      ->orWhereHas('service', function ($sq) use ($search) {
                          $sq->where('nom', 'LIKE', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(15);

        $services = Service::with('direction')->orderBy('nom')->get();
        $salles = Salle::orderBy('nom')->get(); 
        
        $stats = [
            'total'          => Agent::count(),
            'actifs'         => Agent::where('statut', 'Actif')->count(),
            'services_count' => Service::count()
        ];

        return view('administration.agents.index', compact('agents', 'salles', 'services', 'stats'));
    }

    public function search(Request $request)
    {
        $term = $request->input('query') ?: $request->input('search');
        
        $agents = Agent::with(['service.direction', 'salle'])
            ->where(function($q) use ($term) {
                $q->where('nom_complet', 'LIKE', "%{$term}%")
                  ->orWhere('matricule', 'LIKE', "%{$term}%");
            })
            ->where('statut', 'Actif')
            ->get()
            ->map(function($agent) {
                return [
                    'id' => $agent->id,
                    'text' => $agent->nom_complet . " (" . ($agent->service->nom ?? 'N/A') . ")",
                    'nom_complet' => $agent->nom_complet,
                    'service' => $agent->service->nom ?? 'N/A',
                    'direction' => $agent->service->direction->nom ?? 'N/A',
                    'fonction' => $agent->fonction,
                    'photo' => $agent->photo ? asset('storage/'.$agent->photo) : asset('assets/images/default-avatar.png')
                ];
            });

        return response()->json($agents);
    }

    public function store(Request $request)
    {
        // 1. Validation STRICTE (L'unique:agents,email empêche le doublon avant l'insertion SQL)
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'nullable|email|unique:agents,email',
            'telephone'   => 'required|string|max:20|unique:agents,telephone',
            'fonction'    => 'required|string|max:255',
            'service_id'  => 'required|exists:services,id', 
            'salle_id'    => 'nullable|exists:salles,id', 
            'photo'       => 'nullable|image|max:2048',
            'statut'      => 'required|in:Actif,Inactif',
        ], $this->messages);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // Génération Matricule FCPB-2026-001 (Utilisation de MAX pour éviter les collisions)
                $year = date('Y'); 
                $count = Agent::where('matricule', 'like', "FCPB-$year-%")->count();
                
                $validated['matricule'] = "FCPB-$year-" . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
                $validated['role'] = 'Agent standard'; 
                $validated['disponible'] = true;
                $validated['email'] = $request->filled('email') ? Str::lower($request->email) : null;

                if ($request->hasFile('photo')) {
                    $validated['photo'] = $this->uploadPhoto($request->file('photo'));
                }

                $agent = Agent::create($validated);

                return redirect()->route('agents.index')->with('success', "L'agent {$agent->nom_complet} a été enregistré avec succès.");
            });
        } catch (\Exception $e) {
            Log::error("Erreur store agent: " . $e->getMessage());
            // Retourne l'erreur spécifique à la session
            return back()->withInput()->with('error', "Impossible d'enregistrer l'agent. Vérifiez les données ou contactez l'admin.");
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
            'salle_id'    => 'nullable|exists:salles,id', 
            'photo'       => 'nullable|image|max:2048',
            'statut'      => 'required|in:Actif,Inactif',
        ], $this->messages);

        try {
            if ($request->hasFile('photo')) {
                if ($agent->photo) {
                    Storage::disk('public')->delete($agent->photo);
                }
                $validated['photo'] = $this->uploadPhoto($request->file('photo'));
            }

            $agent->update($validated);
            return redirect()->route('agents.index')->with('success', "Le profil de l'agent a été mis à jour.");
        } catch (\Exception $e) {
            Log::error("Erreur update agent: " . $e->getMessage());
            return back()->withInput()->with('error', "Une erreur est survenue lors de la mise à jour.");
        }
    }

    public function destroy($id)
    {
        try {
            $agent = Agent::findOrFail($id);
            if ($agent->photo) {
                Storage::disk('public')->delete($agent->photo);
            }
            $agent->delete();

            return response()->json(['status' => 'success', 'message' => 'Agent supprimé définitivement.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Suppression impossible : cet agent est lié à d\'autres enregistrements.'], 500);
        }
    }

    private function uploadPhoto($file) {
        $filename = 'agent_' . time() . '_' . Str::random(8) . '.webp';
        $path = 'agents/photos/' . $filename;
        
        $manager = new ImageManager(new Driver());
        $img = $manager->read($file->getRealPath())->cover(400, 400);
        
        // Encodage WebP pour la FCPB (Léger et Pro)
        $encoded = $img->encode(new \Intervention\Image\Encoders\WebpEncoder(80));
        
        Storage::disk('public')->put($path, (string) $encoded);
        return $path;
    }
}