<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Mail, Storage, Log, DB};
use Illuminate\Support\Str;
use App\Mail\WelcomeAgentMail;
use Barryvdh\DomPDF\Facade\Pdf;
// Utilisation stricte d'Intervention Image V3 pour PHP 8.4
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AgentController extends Controller
{
    /**
     * 1. Liste des agents avec statistiques.
     */
    public function index()
    {
        $agents = Agent::with('salle')->latest()->paginate(10);
        $salles = Salle::orderBy('nom')->get();
        
        $stats = [
            'total'       => Agent::count(),
            'actifs'      => Agent::where('statut', 'Actif')->count(),
            'disponibles' => Agent::where('disponible', true)->count()
        ];

        return view('administration.agents.index', compact('agents', 'salles', 'stats'));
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
            'salle_id'    => 'required|exists:salles,id',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'role'        => 'required|string|max:255', 
            'statut'      => 'required|in:Actif,Inactif',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // --- LOGIQUE MATRICULE SÉCURISÉE ---
                $year = date('y');
                $lastAgent = Agent::where('matricule', 'like', "FCPB-$year-%")
                                  ->lockForUpdate()
                                  ->latest('id')
                                  ->first();
                
                $nextNumber = 1;
                if ($lastAgent && preg_match('/-(\d+)$/', $lastAgent->matricule, $matches)) {
                    $nextNumber = (int)$matches[1] + 1;
                }
                $validated['matricule'] = "FCPB-$year-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                // --- TRAITEMENT PHOTO ---
                if ($request->hasFile('photo')) {
                    $file = $request->file('photo');
                    $filename = 'agent_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
                    $path = 'agents/photos/' . $filename;

                    $manager = new ImageManager(new Driver());
                    $img = $manager->read($file->getRealPath())->cover(400, 400);
                    
                    Storage::disk('public')->put($path, (string) $img->encodeByExtension($file->getClientOriginalExtension()));
                    $validated['photo'] = $path;
                }

                $validated['disponible'] = true;
                $validated['email'] = $request->filled('email') ? Str::lower($request->email) : null;

                $agent = Agent::create($validated);

                // --- NOTIFICATION MAIL ---
                if ($agent->email) {
                    try {
                        $tempPassword = Str::random(10);
                        Mail::to($agent->email)->send(new WelcomeAgentMail($agent, $tempPassword));
                    } catch (\Exception $e) {
                        Log::warning("Email non envoyé : " . $e->getMessage());
                    }
                }

                return $request->ajax() 
                    ? response()->json(['status' => 'success', 'message' => 'Agent créé.', 'agent' => $agent])
                    : redirect()->route('agents.index')->with('success', "Agent créé avec succès.");
            });
        } catch (\Exception $e) {
            Log::error("Erreur store agent: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * 3. Récupération des données pour la modale (AJAX uniquement).
     * Plus de vue show.blade.php requise.
     */
    public function show(Agent $agent)
    {
        $agent->load('salle');
        return response()->json($agent);
    }

    /**
     * 4. Mise à jour.
     */
    public function update(Request $request, Agent $agent)
    {
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'nullable|email|unique:agents,email,'.$agent->id,
            'telephone'   => 'required|string|max:20|unique:agents,telephone,'.$agent->id,
            'fonction'    => 'required|string|max:255',
            'salle_id'    => 'required|exists:salles,id',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'role'        => 'required|string|max:255', 
            'statut'      => 'required|in:Actif,Inactif',
        ]);

        if ($request->hasFile('photo')) {
            if ($agent->photo) {
                Storage::disk('public')->delete($agent->photo);
            }

            $file = $request->file('photo');
            $path = 'agents/photos/agent_' . time() . '.' . $file->getClientOriginalExtension();
            
            $manager = new ImageManager(new Driver());
            $img = $manager->read($file->getRealPath())->cover(400, 400);
            Storage::disk('public')->put($path, (string) $img->encodeByExtension($file->getClientOriginalExtension()));

            $validated['photo'] = $path;
        }

        $agent->update($validated);

        return $request->ajax() 
            ? response()->json(['status' => 'success', 'message' => "Profil mis à jour."])
            : redirect()->route('agents.index')->with('success', "Mise à jour réussie.");
    }

    /**
     * 5. Badge PDF.
     */
    public function imprimerBadge($id)
    {
        $agent = Agent::with('salle')->findOrFail($id);
        
        $photoBase64 = null;
        if ($agent->photo && Storage::disk('public')->exists($agent->photo)) {
            $photoData = Storage::disk('public')->get($agent->photo);
            $photoBase64 = 'data:image/' . pathinfo($agent->photo, PATHINFO_EXTENSION) . ';base64,' . base64_encode($photoData);
        }

        $logoPath = public_path('img/logo-fcpb.png'); 
        $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;

        $pdf = Pdf::loadView('administration.agents.badge_pdf', [
            'agent' => $agent, 
            'logo'  => $logoBase64, 
            'photo' => $photoBase64
        ]);

        return $pdf->setPaper([0, 0, 243.0, 153.0], 'portrait')->stream("Badge_{$agent->matricule}.pdf");
    }

    /**
     * 6. Suppression.
     */
    public function destroy(Agent $agent)
    {
        if ($agent->rendezVous()->exists() || $agent->visites()->exists()) {
            return response()->json(['status' => 'error', 'message' => 'Agent lié à des données.'], 422);
        }

        if ($agent->photo) {
            Storage::disk('public')->delete($agent->photo);
        }
        
        $agent->delete();
        return response()->json(['status' => 'success', 'message' => 'Agent supprimé.']);
    }
}