<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UtilisateurController extends Controller
{
    /**
     * LISTE DES UTILISATEURS
     */
    public function index()
    {
        $utilisateurs = Utilisateur::orderBy('name')->paginate(10);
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

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'CREATE_USER',
            'table_name' => 'utilisateurs',
            'record_id'  => $utilisateur->id,
            'new_values' => json_encode($utilisateur->only(['name', 'email', 'role', 'status'])),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('utilisateurs.index')
            ->with('success', "L'utilisateur {$utilisateur->name} a été créé.");
    }

    /**
     * VOIR L'HISTORIQUE (Méthode qui manquait et causait l'erreur 500)
     */
    public function show($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        
        // On récupère les logs liés à cet utilisateur
        $logs = AuditLog::where('user_id', $id)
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

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'UPDATE_USER',
            'table_name' => 'utilisateurs',
            'record_id'  => $utilisateur->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($utilisateur->only(['name', 'email', 'role', 'status'])),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Mise à jour effectuée avec succès.');
    }

    /**
     * RÉINITIALISATION DU MOT DE PASSE (Nouvelle Action)
     */
    public function resetPassword($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);
        $nouveauMdp = "FCPB-" . Str::upper(Str::random(6)); // Génère un code type FCPB-A1B2C3

        $utilisateur->update([
            'password' => Hash::make($nouveauMdp)
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'RESET_PASSWORD',
            'table_name' => 'utilisateurs',
            'record_id'  => $utilisateur->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "Le mot de passe de {$utilisateur->name} a été réinitialisé par : {$nouveauMdp}");
    }

    /**
     * SUPPRESSION
     */
    public function destroy($id)
    {
        $utilisateur = Utilisateur::findOrFail($id);

        if ($utilisateur->id === Auth::id()) {
            return back()->with('error', 'Action interdite : vous ne pouvez pas supprimer votre propre compte.');
        }

        AuditLog::create([
            'user_id'    => Auth::id(),
            'action'     => 'DELETE_USER',
            'table_name' => 'utilisateurs',
            'record_id'  => $utilisateur->id,
            'old_values' => json_encode($utilisateur->only(['name', 'email'])),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé définitivement.');
    }
}