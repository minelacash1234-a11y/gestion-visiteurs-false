<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Http, Log};
use App\Models\{User, Setting};
use Carbon\Carbon;

class LoginController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('tableau_de_bord.index');
        }
        return view('auth.login');
    }

    /**
     * Gère la tentative de connexion directe (reCAPTCHA + Identifiants).
     * L'envoi de code par mail a été supprimé pour simplifier l'accès.
     */
    public function login(Request $request)
    {
        // 1. Validation des champs
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'g-recaptcha-response' => ['required'], 
        ], [
            'g-recaptcha-response.required' => 'La validation anti-robot est obligatoire.',
        ]);

        // 2. Vérification reCAPTCHA
        $response = Http::withoutVerifying() 
            ->asForm()
            ->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => env('RECAPTCHA_SECRET_KEY'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);

        if (!$response->json('success')) {
            return back()->withErrors(['captcha' => 'La vérification anti-robot a échoué.'])->onlyInput('email');
        }

        // 3. Recherche de l'utilisateur
        $user = User::where('email', $request->email)->first();

        // 4. Vérification Identifiants + Statut
        if ($user && Hash::check($request->password, $user->password)) {
            
            // --- PROTECTION COMPTE INACTIF ---
            if (!$user->isActive()) {
                return back()->withErrors([
                    'email' => 'Votre compte est inactif. L\'accès vous est refusé.',
                ])->onlyInput('email');
            }

            // --- CONNEXION DIRECTE (SANS MAIL) ---
            
            // On connecte l'utilisateur immédiatement
            Auth::login($user, $request->boolean('remember'));
            
            // Mise à jour de la date de dernière connexion
            $user->update([
                'last_login_at' => now(),
                'login_code' => null, // Nettoyage par sécurité
                'login_code_expires_at' => null
            ]);
            
            // Régénération de la session pour la sécurité
            $request->session()->regenerate();

            // Récupération du nom de l'application
            $appName = Setting::where('key', 'app_name')->first()?->value ?? 'FCPB-Gestion-Visiteurs';

            // Redirection vers le tableau de bord avec message de bienvenue
            return redirect()->route('tableau_de_bord.index')
                ->with('success', "Bienvenue " . $user->name . " sur $appName.");
        }

        // Si les identifiants sont faux
        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas.',
        ])->onlyInput('email');
    }

    /**
     * Déconnexion.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté.');
    }
}