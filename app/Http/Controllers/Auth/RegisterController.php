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
        $request->validate([
            'name' => ['required', 'string', 'max:255'], 
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            // CORRECTION : On accepte "Agent d'accueil" car c'est ce que votre formulaire envoie
            'role' => ['required', 'in:agent,Agent d\'accueil'], 
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Le nom complet est obligatoire.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'role.required' => 'Veuillez sélectionner un rôle.'
        ]);

        try {
            // 2. Création de l'utilisateur
            // On force la valeur 'agent' en base de données peu importe le texte du formulaire
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => 'agent', 
                'password' => Hash::make($request->password),
                'status' => 'active', 
            ]);

            // 3. Connexion automatique
            Auth::login($user);

            // 4. Sécurité session
            $request->session()->regenerate();

            // 5. Redirection
            return redirect()->route('tableau_de_bord.index')
                ->with('success', 'Votre compte agent a été créé avec succès. Bienvenue à la FCPB !');

        } catch (\Exception $e) {
            Log::error("Erreur lors de l'inscription agent FCPB : " . $e->getMessage());
            
            return back()->withInput()->withErrors([
                'email' => 'Erreur technique : ' . $e->getMessage()
            ]);
        }
    }
}