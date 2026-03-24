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
     * LISTE DES UTILISATEURS (Avec Recherche)
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        // On trie par nom et on ajoute la recherche si elle est présente
        $utilisateurs = User::when($search, function ($query, $search) {
            return $query->where('name', 'LIKE', "%{$search}%")
                         ->orWhere('email', 'LIKE', "%{$search}%");
        })
        ->orderBy('name')
        ->paginate(10)
        ->withQueryString(); // Garde la recherche active lors du changement de page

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
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,agent,responsable',
            'password' => 'required|min:8|confirmed'
        ]);

        $utilisateur = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
            'status'   => $request->status ?? 'actif',
        ]);

        // LOG D'AUDIT
        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'CREATE_USER',
            'table_name' => 'users',
            'record_id'  => $utilisateur->id,
            'new_values' => json_encode($utilisateur->only(['name', 'email', 'role', 'status'])),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('utilisateurs.index')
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
                        ->orderBy('created_at', 'desc')
                        ->take(50)
                        ->get();

        return view('utilisateurs.show', compact('utilisateur', 'logs'));
    }

    /**
     * FORMULAIRE MODIFICATION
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
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $utilisateur->id,
            'role'   => 'required|in:admin,agent,responsable',
            'status' => 'required|in:actif,inactif'
        ]);

        if ($utilisateur->id === Auth::id() && $request->status === 'inactif') {
            return back()->with('error', 'Action impossible : Vous ne pouvez pas désactiver votre propre compte.');
        }

        $oldValues = $utilisateur->only(['name', 'email', 'role', 'status']);
        
        $utilisateur->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'role'   => $request->role,
            'status' => $request->status,
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'UPDATE_USER',
            'table_name' => 'users',
            'record_id'  => $utilisateur->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($utilisateur->only(['name', 'email', 'role', 'status'])),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('utilisateurs.index')
            ->with('success', "L'utilisateur {$utilisateur->name} a été mis à jour.");
    }

    /**
     * RÉINITIALISATION DU MOT DE PASSE
     */
    public function resetPassword($id)
    {
        $utilisateur = User::findOrFail($id);
        $nouveauMdp = "FCPB-" . Str::upper(Str::random(6));

        $utilisateur->update([
            'password' => Hash::make($nouveauMdp)
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'RESET_PASSWORD',
            'table_name' => 'users',
            'record_id'  => $utilisateur->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "Mot de passe de {$utilisateur->name} réinitialisé : {$nouveauMdp}");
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

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'DELETE_USER',
            'table_name' => 'users',
            'record_id'  => $utilisateur->id,
            'old_values' => json_encode($utilisateur->only(['name', 'email', 'role'])),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}