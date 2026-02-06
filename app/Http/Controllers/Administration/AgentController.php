<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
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

        return DB::transaction(function () use ($request, $validated) {
            // Génération du Matricule (FCPB-26-001)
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

            // Notification Mail
            if ($agent->email) {
                try {
                    $tempPassword = Str::random(10);
                    Mail::to($agent->email)->send(new WelcomeAgentMail($agent, $tempPassword));
                } catch (\Exception $e) {
                    Log::error("Échec email agent {$agent->id}: " . $e->getMessage());
                }
            }

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success', 
                    'message' => "L'agent {$agent->nom_complet} a été créé avec succès.",
                    'agent' => $agent
                ]);
            }

            return redirect()->route('agents.index')
                ->with('success', "L'agent <b>{$agent->nom_complet}</b> a été créé.");
        });
    }

    /**
     * 3. Détails d'un agent (Pour l'action "Voir")
     */
    public function show(Agent $agent)
    {
        $agent->load('salle');
        if (request()->ajax()) {
            return response()->json($agent);
        }
        return view('administration.agents.show', compact('agent'));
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

        if ($request->ajax()) {
            return response()->json(['status' => 'success', 'message' => "Le profil de l'agent a été mis à jour."]);
        }

        return redirect()->route('agents.index')->with('success', "Profil mis à jour.");
    }

    /**
     * 5. Badge PDF - Format CR80 optimisé.
     */
    public function imprimerBadge($id)
    {
        $agent = Agent::with('salle')->findOrFail($id);
        
        $photoBase64 = null;
        if ($agent->photo && Storage::disk('public')->exists($agent->photo)) {
            $photoPath = storage_path('app/public/' . $agent->photo);
        } else {
            $photoPath = public_path('img/default-avatar.png');
        }

        if (file_exists($photoPath)) {
            $photoData = file_get_contents($photoPath);
            $photoBase64 = 'data:image/' . pathinfo($photoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode($photoData);
        }

        $logoPath = public_path('img/logo-fcpb.png'); 
        $logoBase64 = file_exists($logoPath) 
            ? 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($logoPath)) 
            : null;

        $data = ['agent' => $agent, 'logo' => $logoBase64, 'photo' => $photoBase64];

        // Hauteur 152.0 pour éviter la page blanche sur DomPDF
        return Pdf::loadView('administration.agents.badge_pdf', $data)
            ->setPaper([0, 0, 243.78, 152.0], 'portrait') 
            ->setWarnings(false)
            ->stream("Badge_{$agent->matricule}.pdf");
    }

    /**
     * 6. Recherche Select2.
     */
    public function search(Request $request)
    {
        $term = $request->q;
        $results = Agent::where('nom_complet', 'like', "%$term%")
            ->where('statut', 'Actif')
            ->with('salle')
            ->get()
            ->map(fn($agent) => [
                'id'       => $agent->id,
                'text'     => "{$agent->nom_complet} ({$agent->fonction})",
                'salle_id' => $agent->salle_id,
                'bureau'   => $agent->salle->nom ?? 'N/A'
            ]);

        return response()->json(['results' => $results]);
    }

    /**
     * 7. Suppression sécurisée.
     */
    public function destroy(Agent $agent)
    {
        try {
            if ($agent->visites()->exists()) {
                return response()->json([
                    'status'  => 'error', 
                    'message' => 'Impossible de supprimer : cet agent est lié à des visites.'
                ], 422);
            }

            if ($agent->photo) {
                Storage::disk('public')->delete($agent->photo);
            }
            
            $agent->delete();
            return response()->json(['status' => 'success', 'message' => 'Agent supprimé définitivement.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Erreur technique : ' . $e->getMessage()], 500);
        }
    }
}