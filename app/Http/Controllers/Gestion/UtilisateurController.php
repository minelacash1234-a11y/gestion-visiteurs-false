<?php

namespace App\Http\Controllers\Gestion;


use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    /* =========================
       LISTE DES UTILISATEURS
    ==========================*/
    public function index()
    {
        $utilisateurs = User::orderBy('name')->get();
        return view('utilisateurs.index', compact('utilisateurs'));
    }

    /* =========================
       FORMULAIRE CREATION
    ==========================*/
    public function create()
    {
        return view('utilisateurs.create');
    }

    /* =========================
       ENREGISTREMENT
    ==========================*/
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:admin,agent,responsable',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /* =========================
       FORMULAIRE MODIFICATION
    ==========================*/
    public function edit(User $utilisateur)
    {
        return view('utilisateurs.edit', compact('utilisateur'));
    }

    /* =========================
       MISE A JOUR
    ==========================*/
    public function update(Request $request, User $utilisateur)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $utilisateur->id,
            'role' => 'required|in:admin,agent,responsable'
        ]);

        $utilisateur->update($request->only('name', 'email', 'role'));

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /* =========================
       SUPPRESSION
    ==========================*/
    public function destroy(User $utilisateur)
    {
        if ($utilisateur->id === auth()->id()) {
            return back()->with('error', 'Suppression impossible : utilisateur connecté.');
        }

        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé.');
    }
}
