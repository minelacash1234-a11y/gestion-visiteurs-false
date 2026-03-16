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
        // 1. Validation stricte des données
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', 'in:admin,agent,responsable'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // Min 8 caractères pour plus de sécurité
        ], [
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'role.in' => 'Le rôle sélectionné n\'est pas valide.'
        ]);

        try {
            // 2. Création de l'utilisateur
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'password' => Hash::make($request->password),
                'is_active' => true, // On active le compte par défaut
            ]);

            // 3. Connexion automatique
            Auth::login($user);

            // 4. Régénération de la session (Sécurité anti-fixation)
            $request->session()->regenerate();

            // 5. Redirection vers le tableau de bord avec message de succès
            return redirect()->route('tableau_de_bord.index')
                ->with('success', 'Votre compte a été créé avec succès. Bienvenue à la FCPB !');

        } catch (\Exception $e) {
            // En cas d'erreur imprévue (ex: base de données)
            Log::error("Erreur lors de l'inscription : " . $e->getMessage());
            return back()->withInput()->withErrors(['email' => 'Une erreur est survenue lors de la création du compte.']);
        }
    }
}