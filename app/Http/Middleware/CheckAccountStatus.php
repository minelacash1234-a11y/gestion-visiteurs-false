<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    /**
     * Gère une requête entrante.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Vérifier si l'utilisateur est authentifié
        if (Auth::check()) {
            $user = Auth::user();

            // 2. Vérifier si le statut est différent de 'active'
            // On utilise strtolower pour éviter les problèmes de casse (Active vs active)
            if (strtolower($user->status) !== 'active') {
                
                // 3. Déconnexion immédiate de la session
                Auth::logout();

                // 4. Invalidation de la session pour empêcher toute réutilisation
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // 5. Redirection avec un message d'erreur explicite
                return redirect()->route('login')->withErrors([
                    'email' => 'Votre compte a été désactivé par un administrateur. Accès refusé.',
                ]);
            }
        }

        return $next($request);
    }
}