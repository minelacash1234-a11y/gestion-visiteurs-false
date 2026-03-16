<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Mail, Http};
use App\Models\{User, Setting};
use App\Mail\LoginConfirmationCode; 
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
     * Gère la tentative de connexion (reCAPTCHA + Identifiants).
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

        // 2. Vérification reCAPTCHA (Correction cURL error 60 maintenue)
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
            
            // Vérification si le compte est actif
            if (method_exists($user, 'isActive') && !$user->isActive()) {
                return back()->withErrors([
                    'email' => 'Votre compte est désactivé. Veuillez contacter un administrateur.',
                ])->onlyInput('email');
            }

            // --- ÉTAPE DOUBLE AUTHENTIFICATION (2FA) ---
            
            // Génération d'un code robuste à 6 chiffres
            $code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            
            $user->update([
                'login_code' => $code,
                'login_code_expires_at' => now()->addMinutes(15),
            ]);

            // Envoi du mail
            try {
                Mail::to($user->email)->send(new LoginConfirmationCode($code));
            } catch (\Exception $e) {
                return back()->withErrors(['email' => "Erreur d'envoi du mail. Vérifiez votre connexion SMTP."]);
            }

            // Stockage temporaire en session
            session([
                'pending_user_id' => $user->id,
                'remember_me' => $request->boolean('remember')
            ]);

            return redirect()->route('login.verify')
                ->with('info', 'Un code de confirmation a été envoyé à votre adresse email.');
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas.',
        ])->onlyInput('email');
    }

    /**
     * Affiche le formulaire de saisie du code (2FA).
     */
    public function showVerifyForm()
    {
        if (!session()->has('pending_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.verify-code');
    }

    /**
     * Vérifie le code mail et connecte l'utilisateur.
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6'
        ], [
            'code.size' => 'Le code doit comporter exactement 6 chiffres.'
        ]);

        if (!session()->has('pending_user_id')) {
            return redirect()->route('login');
        }

        $user = User::findOrFail(session('pending_user_id'));

        // Vérification du code et de l'expiration
        if ($user->login_code === $request->code && 
           ($user->login_code_expires_at && now()->isBefore($user->login_code_expires_at))) {
            
            // Connexion officielle
            Auth::login($user, session('remember_me', false));
            
            // Nettoyage et enregistrement de la date de connexion (Colone maintenant existante)
            $user->update([
                'login_code' => null, 
                'login_code_expires_at' => null,
                'last_login_at' => now() 
            ]);
            
            session()->forget(['pending_user_id', 'remember_me']);
            $request->session()->regenerate();

            $appName = Setting::where('key', 'app_name')->first()?->value ?? 'FCPB';

            return redirect()->route('tableau_de_bord.index')
                ->with('success', "Bienvenue sur l'interface $appName.");
        }

        return back()->withErrors(['code' => 'Le code est invalide ou a expiré.']);
    }

    /**
     * Déconnexion complète.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Session fermée avec succès.');
    }
}