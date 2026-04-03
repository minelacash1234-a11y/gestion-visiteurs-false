<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\User; // Utilisation du modèle User comme identifié dans vos migrations
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UtilisateurController extends Controller
{
    /**
     * LISTE DES UTILISATEURS (Recherche, Pagination et Statistiques)
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $utilisateurs = User::when($search, function ($query, $search) {
            return $query->where(function($q) use ($search) {
                // Utilisation de nom_complet pour la recherche selon votre schéma
                $q->where('nom_complet', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        })
        ->latest() 
        ->paginate(10)
        ->withQueryString();

        $stats = [
            // Synchronisation avec les valeurs 'active' et 'inactive' constatées
            'actifs'   => User::where('status', 'active')->count(),
            'inactifs' => User::where('status', 'inactive')->count(),
            'admins'   => User::where('role', 'admin')->count(),
        ];

        return view('utilisateurs.index', compact('utilisateurs', 'stats'));
    }

    /**
     * FORMULAIRE DE CRÉATION
     */
    public function create()
    {
        return view('utilisateurs.create');
    }

    /**
     * ENREGISTREMENT
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'role'        => 'required|in:admin,agent,responsable,superviseur',
            'password'    => 'required|min:8|confirmed'
        ], [
            'email.unique' => 'Cette adresse email est déjà enregistrée.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.'
        ]);

        $utilisateur = User::create([
            'nom_complet' => $request->nom_complet,
            'email'       => $request->email,
            'role'        => $request->role,
            'password'    => Hash::make($request->password),
            'status'      => 'active', // Forcer 'active' pour éviter le statut inactif par défaut
        ]);

        $this->logAction($request, 'CREATE_USER', $utilisateur->id, null, $utilisateur->only(['nom_complet', 'email', 'role', 'status']));

        return redirect()->route('admin.utilisateurs.index')
            ->with('success', "L'utilisateur {$utilisateur->nom_complet} a été créé avec succès.");
    }

    /**
     * VOIR LES DÉTAILS
     */
    public function show($id)
    {
        $utilisateur = User::findOrFail($id);
        
        $logs = AuditLog::where('record_id', $id)
                        ->where('table_name', 'users')
                        ->latest()
                        ->take(50)
                        ->get();

        return view('utilisateurs.show', compact('utilisateur', 'logs'));
    }

    /**
     * FORMULAIRE DE MODIFICATION
     */
    public function edit($id)
    {
        $utilisateur = User::findOrFail($id);
        return view('utilisateurs.edit', compact('utilisateur'));
    }

    /**
     * MISE À JOUR
     */
    public function update(Request $request, $id)
    {
        $utilisateur = User::findOrFail($id);

        $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $utilisateur->id,
            'role'        => 'required|in:admin,agent,responsable,superviseur',
            'status'      => 'required|in:active,inactive',
            'password'    => 'nullable|min:8|confirmed' 
        ]);

        // Empêcher l'auto-modification du rôle pour des raisons de sécurité
        if ($utilisateur->id === Auth::id() && $request->role !== $utilisateur->role) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $oldValues = $utilisateur->only(['nom_complet', 'email', 'role', 'status']);
        $data = $request->only(['nom_complet', 'email', 'role', 'status']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $utilisateur->update($data);

        $this->logAction($request, 'UPDATE_USER', $utilisateur->id, $oldValues, $utilisateur->only(['nom_complet', 'email', 'role', 'status']));

        return redirect()->route('admin.utilisateurs.index')
            ->with('success', "L'utilisateur {$utilisateur->nom_complet} a été mis à jour.");
    }

    /**
     * ACTIVATION / DÉSACTIVATION RAPIDE
     */
    public function toggle(Request $request, $id)
    {
        $utilisateur = User::findOrFail($id);

        if ($utilisateur->id === Auth::id()) {
            return back()->with('error', 'Action impossible : Vous ne pouvez pas désactiver votre propre compte.');
        }

        $oldStatus = $utilisateur->status;
        // Utilisation de strtolower pour une comparaison robuste
        $nouveauStatut = (strtolower($oldStatus) === 'active') ? 'inactive' : 'active';

        $utilisateur->update(['status' => $nouveauStatut]);

        $this->logAction($request, 'TOGGLE_USER_STATUS', $utilisateur->id, ['status' => $oldStatus], ['status' => $nouveauStatut]);

        $message = $nouveauStatut === 'active' ? 'activé' : 'désactivé';
        return back()->with('success', "Le compte de {$utilisateur->nom_complet} a été $message.");
    }

    /**
     * RÉINITIALISATION DU MOT DE PASSE (Format FCPB)
     */
    public function resetPassword(Request $request, $id)
    {
        $utilisateur = User::findOrFail($id);
        // Génération d'un mot de passe temporaire lisible
        $nouveauMdp = "FCPB-" . Str::upper(Str::random(6));

        $utilisateur->update([
            'password' => Hash::make($nouveauMdp)
        ]);

        $this->logAction($request, 'RESET_PASSWORD', $utilisateur->id);

        return back()->with('success', "Nouveau mot de passe pour {$utilisateur->nom_complet} : {$nouveauMdp}");
    }

    /**
     * SUPPRESSION
     */
    public function destroy($id)
    {
        $utilisateur = User::findOrFail($id);

        if ($utilisateur->id === Auth::id()) {
            return back()->with('error', 'Action impossible : Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Log de la suppression avant que l'objet ne disparaisse
        $this->logAction(request(), 'DELETE_USER', $utilisateur->id, $utilisateur->only(['nom_complet', 'email', 'role']));

        $utilisateur->delete();

        return redirect()->route('admin.utilisateurs.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * MÉTHODE PRIVÉE POUR L'AUDIT
     */
    private function logAction($request, $action, $recordId, $oldValues = null, $newValues = null)
    {
        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => $action,
            'table_name' => 'users',
            'record_id'  => $recordId,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}