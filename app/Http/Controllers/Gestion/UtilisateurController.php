<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Sécurité pour les transactions si besoin

class UtilisateurController extends Controller
{
    /**
     * LISTE DES UTILISATEURS
     * La numérotation commence à 1 dans la vue grâce à paginate().
     */
    public function index()
    {
        $utilisateurs = Utilisateur::orderBy('name')->paginate(10);
        
        // Correction confirmée du chemin de vue
        return view('utilisateurs.index', compact('utilisateurs'));
    }

    /**
     * FORMULAIRE CRÉATION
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email',
            'role' => 'required|in:admin,agent,responsable',
            'password' => 'required|min:8|confirmed'
        ]);

        $utilisateur = Utilisateur::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'status' => 'actif',
        ]);

        // TRACABILITÉ FCPB
        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'CREATE_USER',
            'table_name' => 'utilisateurs',
            'record_id'  => $utilisateur->id,
            'new_values' => $utilisateur->only(['name', 'email', 'role']), // JSON auto
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur ' . $utilisateur->name . ' créé avec succès.');
    }

    /**
     * FORMULAIRE MODIFICATION
     */
    public function edit($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        return view('utilisateurs.edit', compact('utilisateur'));
    }

    /**
     * MISE À JOUR
     */
    public function update(Request $request, $id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:utilisateurs,email,' . $utilisateur->id,
            'role'   => 'required|in:admin,agent,responsable',
            'status' => 'required|in:actif,inactif'
        ]);

        $oldValues = $utilisateur->only(['name', 'email', 'role', 'status']);
        
        $utilisateur->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'role'   => $request->role,
            'status' => $request->status,
        ]);

        // TRACABILITÉ FCPB
        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'UPDATE_USER',
            'table_name' => 'utilisateurs',
            'record_id'  => $utilisateur->id,
            'old_values' => $oldValues,
            'new_values' => $utilisateur->only(['name', 'email', 'role', 'status']),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * SUPPRESSION
     */
    public function destroy($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        // Sécurité FCPB : On ne se supprime pas soi-même
        if ($utilisateur->id === Auth::id()) {
            return back()->with('error', 'Action interdite : vous ne pouvez pas supprimer votre propre compte.');
        }

        // TRACABILITÉ FCPB
        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'DELETE_USER',
            'table_name' => 'utilisateurs',
            'record_id'  => $utilisateur->id,
            'old_values' => $utilisateur->only(['name', 'email']),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé de la base FCPB.');
    }
}