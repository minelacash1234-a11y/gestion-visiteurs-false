<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\User;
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

        // Correction : Tri par date de création décroissante (latest) 
        // pour que le nouveau compte s'affiche en haut de la liste.
        $utilisateurs = User::when($search, function ($query, $search) {
            return $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        })
        ->latest() 
        ->paginate(10)
        ->withQueryString();

        // Optimisation des statistiques en une seule requête si possible, 
        // ou restons simple pour la lisibilité :
        $stats = [
            'actifs'   => User::where('status', 'actif')->count(),
            'inactifs' => User::where('status', 'inactif')->count(),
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
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required|in:admin,agent,responsable,superviseur',
            'password' => 'required|min:8|confirmed'
        ]);

        $utilisateur = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
            'status'   => 'actif',
        ]);

        $this->logAction($request, 'CREATE_USER', $utilisateur->id, null, $utilisateur->only(['name', 'email', 'role', 'status']));

        // Utilisation du nom de route correct selon votre structure
        return redirect()->route('admin.utilisateurs.index')
            ->with('success', "L'utilisateur {$utilisateur->name} a été créé avec succès.");
    }

    /**
     * VOIR LES DÉTAILS
     */
    public function show($id)
    {
        $utilisateur = User::findOrFail($id);
        
        $logs = AuditLog::where('record_id', $id)
                        ->where('table_name', 'users')
                        ->latest() // Utilisation de latest() pour les logs aussi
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
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $utilisateur->id,
            'role'  => 'required|in:admin,agent,responsable,superviseur',
        ]);

        $oldValues = $utilisateur->only(['name', 'email', 'role', 'status']);
        $utilisateur->update($request->only(['name', 'email', 'role']));

        $this->logAction($request, 'UPDATE_USER', $utilisateur->id, $oldValues, $utilisateur->only(['name', 'email', 'role', 'status']));

        return redirect()->route('admin.utilisateurs.index')
            ->with('success', "L'utilisateur {$utilisateur->name} a été mis à jour.");
    }

    /**
     * ACTIVATION / DÉSACTIVATION
     */
    public function toggle(Request $request, $id)
    {
        $utilisateur = User::findOrFail($id);

        if ($utilisateur->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre statut.');
        }

        $oldStatus = $utilisateur->status;
        // Gestion de la casse pour éviter les erreurs de comparaison
        $nouveauStatut = (strtolower($oldStatus) === 'actif') ? 'inactif' : 'actif';

        $utilisateur->update(['status' => $nouveauStatut]);

        $this->logAction($request, 'TOGGLE_USER_STATUS', $utilisateur->id, ['status' => $oldStatus], ['status' => $nouveauStatut]);

        $message = $nouveauStatut === 'actif' ? 'activé' : 'désactivé';
        return back()->with('success', "Le compte de {$utilisateur->name} a été $message.");
    }

    /**
     * RÉINITIALISATION DU MOT DE PASSE
     */
    public function resetPassword(Request $request, $id)
    {
        $utilisateur = User::findOrFail($id);
        // Format personnalisé FCPB
        $nouveauMdp = "FCPB-" . Str::upper(Str::random(6));

        $utilisateur->update([
            'password' => Hash::make($nouveauMdp)
        ]);

        $this->logAction($request, 'RESET_PASSWORD', $utilisateur->id);

        return back()->with('success', "Nouveau mot de passe pour {$utilisateur->name} : {$nouveauMdp}");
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

        $this->logAction(request(), 'DELETE_USER', $utilisateur->id, $utilisateur->only(['name', 'email', 'role']));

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