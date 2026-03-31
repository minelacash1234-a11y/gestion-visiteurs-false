<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    /**
     * Affiche le formulaire d'inscription.
     */
    public function showRegistrationForm()
    {
        // Empêcher un utilisateur déjà connecté de créer un compte
        if (Auth::check()) {
            return redirect()->route('tableau_de_bord.index');
        }
        return view('auth.register');
    }

    /**
     * Gère la création du compte.
     */
    public function register(Request $request)
    {
        // 1. Validation des données
        // Restriction : Seul le rôle 'agent' est désormais valide
        $request->validate([
            'nom_complet' => ['required', 'string', 'max:255'], 
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', 'in:agent'], // Sécurité : n'accepte que 'agent'
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nom_complet.required' => 'Le nom complet est obligatoire.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'role.in' => 'Seule la création d\'un compte agent est autorisée.'
        ]);

        try {
            // 2. Création de l'utilisateur
            // On force 'agent' et 'active' conformément à vos fichiers de migration
            $user = User::create([
                'nom_complet' => $request->nom_complet,
                'email' => $request->email,
                'role' => 'agent', 
                'password' => Hash::make($request->password),
                'status' => 'active', 
            ]);

            // 3. Connexion automatique
            Auth::login($user);

            // 4. Régénération de la session
            $request->session()->regenerate();

            // 5. Redirection
            return redirect()->route('tableau_de_bord.index')
                ->with('success', 'Votre compte agent a été créé avec succès. Bienvenue à la FCPB !');

        } catch (\Exception $e) {
            // Log de l'erreur pour le débogage
            Log::error("Erreur lors de l'inscription agent : " . $e->getMessage());
            
            return back()->withInput()->withErrors([
                'email' => 'Une erreur est survenue lors de la création du compte.'
            ]);
        }
    }
}