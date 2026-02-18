<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;

class LoginController extends Controller
{
    /**
     * Empêche l'accès au login si déjà connecté (sauf pour logout).
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Affiche le formulaire de connexion.
     */
    public function showLoginForm()
    {
        // Sécurité supplémentaire contre la page blanche : 
        // Si l'utilisateur est déjà authentifié, on le renvoie au tableau de bord.
        if (Auth::check()) {
            return redirect()->route('tableau_de_bord.index');
        }

        return view('auth.login');
    }

    /**
     * Gère la tentative de connexion.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Optionnel : Vous pourriez ici vérifier si l'on est hors weekend 
        // car personne n'est au travail les samedis et dimanches [cite: 2026-02-09]

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Message de bienvenue avec le nom de l'appli paramétré
            $appName = Setting::get('app_name', 'FCPB');
            
            return redirect()->intended(route('tableau_de_bord.index'))
                ->with('success', "Bienvenue sur le système $appName");
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    /**
     * Déconnexion de l'utilisateur.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}