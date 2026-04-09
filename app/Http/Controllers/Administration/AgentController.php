<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\{Agent, Salle, Service};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Storage, Log, DB};
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;

class AgentController extends Controller
{
    protected $messages = [
        'name.required'        => 'Le nom complet de l\'agent est obligatoire.',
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
            ->withCount(['visites' => function ($query) {
                $query->where('statut', 'en_cours');
            }])
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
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
                $q->where('name', 'LIKE', "%{$term}%")
                  ->orWhere('matricule', 'LIKE', "%{$term}%");
            })
            ->where('statut', 'Actif')
            ->get()
            ->map(function($agent) {
                return [
                    'id' => $agent->id,
                    'text' => $agent->name . " (" . ($agent->service->nom ?? 'N/A') . ")",
                    'name' => $agent->name,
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
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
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
                // On prépare les données
                $data = $validated;
                $data['role'] = 'Agent standard'; 
                $data['disponible'] = true;
                $data['email'] = $request->filled('email') ? Str::lower($request->email) : null;
                // Note: Le matricule est généré automatiquement par le modèle Agent (méthode boot)

                if ($request->hasFile('photo')) {
                    $data['photo'] = $this->uploadPhoto($request->file('photo'));
                }

                $agent = Agent::create($data);

                return redirect()->route('agents.index')->with('success', "L'agent {$agent->name} a été enregistré avec succès.");
            });
        } catch (\Exception $e) {
            Log::error("Erreur store agent FCPB: " . $e->getMessage());
            return back()->withInput()->with('error', "Impossible d'enregistrer l'agent. Erreur: " . $e->getMessage());
        }
    }

    public function update(Request $request, Agent $agent)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'nullable|email|unique:agents,email,'.$agent->id,
            'telephone'   => 'required|string|max:20|unique:agents,telephone,'.$agent->id,
            'fonction'    => 'required|string|max:255',
            'service_id'  => 'required|exists:services,id', 
            'salle_id'    => 'nullable|exists:salles,id', 
            'photo'       => 'nullable|image|max:2048',
            'statut'      => 'required|in:Actif,Inactif',
        ], $this->messages);

        try {
            $data = $validated;

            if ($request->hasFile('photo')) {
                if ($agent->photo) {
                    Storage::disk('public')->delete($agent->photo);
                }
                $data['photo'] = $this->uploadPhoto($request->file('photo'));
            }

            $agent->update($data);
            return redirect()->route('agents.index')->with('success', "Le profil de l'agent {$agent->name} a été mis à jour.");
        } catch (\Exception $e) {
            Log::error("Erreur update agent FCPB: " . $e->getMessage());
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
            Log::error("Erreur suppression agent : " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Suppression impossible.'], 500);
        }
    }

    private function uploadPhoto($file) {
        $filename = 'agent_' . time() . '_' . Str::random(8) . '.webp';
        $path = 'agents/photos/' . $filename;
        
        $manager = new ImageManager(new Driver());
        $img = $manager->read($file->getRealPath())->cover(400, 400);
        $encoded = $img->encode(new WebpEncoder(80));
        
        Storage::disk('public')->put($path, $encoded);
        return $path;
    }
}