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
            'role'        => 'required|in:Personnel,Accueil,Responsable,Admin',
            'statut'      => 'required|in:Actif,Inactif',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // Génération automatique du matricule FCPB-YY-XXX
                $year = date('y');
                $lastAgent = Agent::where('matricule', 'like', "FCPB-$year-%")->latest('id')->first();
                $nextNumber = 1;

                if ($lastAgent && preg_match('/-(\d+)$/', $lastAgent->matricule, $matches)) {
                    $nextNumber = (int)$matches[1] + 1;
                }

                $validated['matricule'] = "FCPB-$year-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                $validated['disponible'] = true;
                $validated['email'] = $request->filled('email') ? Str::lower($request->email) : null;

                if ($request->hasFile('photo')) {
                    $validated['photo'] = $request->file('photo')->store('agents/photos', 'public');
                }

                $agent = Agent::create($validated);

                // Notification Mail sécurisée
                if ($agent->email) {
                    try {
                        $tempPassword = Str::random(10);
                        Mail::to($agent->email)->send(new WelcomeAgentMail($agent, $tempPassword));
                    } catch (\Exception $e) {
                        Log::warning("Email non envoyé à l'agent {$agent->id}: " . $e->getMessage());
                    }
                }

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 'success', 
                        'message' => "L'agent {$agent->nom_complet} a été créé.",
                        'agent' => $agent
                    ]);
                }

                return redirect()->route('agents.index')->with('success', "Agent créé avec succès.");
            });
        } catch (\Exception $e) {
            Log::error("Erreur store agent: " . $e->getMessage());
            return back()->withInput()->with('error', "Une erreur technique est survenue.");
        }
    }

    /**
     * 3. Détails d'un agent (Remplissage automatique du RDV)
     */
    public function getDetails(Agent $agent)
    {
        // On charge explicitement la salle pour avoir le bâtiment et le nom du bureau
        $agent->load('salle');

        return response()->json([
            'status'   => 'success',
            'email'    => $agent->email,
            'fonction' => $agent->fonction,
            'bureau'   => $agent->salle->nom ?? 'N/A',
            'batiment' => $agent->salle->batiment ?? 'Siège', 
        ]);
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
            'role'        => 'required|in:Personnel,Accueil,Responsable,Admin',
            'statut'      => 'required|in:Actif,Inactif',
        ]);

        if ($request->hasFile('photo')) {
            if ($agent->photo) {
                Storage::disk('public')->delete($agent->photo);
            }
            $validated['photo'] = $request->file('photo')->store('agents/photos', 'public');
        }

        $agent->update($validated);

        return $request->ajax() 
            ? response()->json(['status' => 'success', 'message' => "Profil mis à jour."])
            : redirect()->route('agents.index')->with('success', "Mise à jour réussie.");
    }

    /**
     * 5. Badge PDF (Optimisé avec Base64 pour éviter les problèmes de rendu PDF)
     */
    public function imprimerBadge($id)
    {
        $agent = Agent::with('salle')->findOrFail($id);
        
        // Gestion de la photo
        $photoPath = ($agent->photo && Storage::disk('public')->exists($agent->photo))
            ? storage_path('app/public/' . $agent->photo)
            : public_path('img/default-avatar.png');

        $photoBase64 = file_exists($photoPath) 
            ? 'data:image/' . pathinfo($photoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($photoPath)) 
            : null;

        // Gestion du logo
        $logoPath = public_path('img/logo-fcpb.png'); 
        $logoBase64 = file_exists($logoPath) 
            ? 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($logoPath)) 
            : null;

        $pdf = Pdf::loadView('administration.agents.badge_pdf', [
            'agent' => $agent, 
            'logo'  => $logoBase64, 
            'photo' => $photoBase64
        ]);

        return $pdf->setPaper([0, 0, 243.78, 152.0], 'portrait') // Format badge standard
                   ->stream("Badge_{$agent->matricule}.pdf");
    }

    /**
     * 6. Recherche AJAX (TomSelect compatible)
     */
    public function search(Request $request)
    {
        $term = $request->query('q');

        $agents = Agent::where('nom_complet', 'like', "%{$term}%")
            ->where('statut', 'Actif')
            ->limit(10)
            ->get();

        $results = $agents->map(fn($agent) => [
            'id'   => $agent->id,
            'text' => $agent->nom_complet . " (" . $agent->fonction . ")"
        ]);

        return response()->json(['results' => $results]);
    }

    /**
     * 7. Suppression avec vérification d'intégrité
     */
    public function destroy(Agent $agent)
    {
        // Empêcher la suppression si l'agent a déjà reçu des gens (intégrité des rapports)
        if ($agent->visites()->exists()) {
            return response()->json([
                'status'  => 'error', 
                'message' => 'Action impossible : cet agent possède un historique de visites.'
            ], 422);
        }

        if ($agent->photo) {
            Storage::disk('public')->delete($agent->photo);
        }
        
        $agent->delete();
        return response()->json(['status' => 'success', 'message' => 'Agent supprimé.']);
    }
}