<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Gère une requête entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Vérifier si le compte est actif (Sécurité supplémentaire)
        if (!Auth::user()->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Votre compte a été suspendu. Veuillez contacter l\'administrateur.');
        }

        // 3. Vérifier le rôle administratif
        if (!Auth::user()->isAdmin()) {
            // Journaliser la tentative d'accès non autorisé (Optionnel mais recommandé)
            // AuditService::log('UNAUTHORIZED_ACCESS_ATTEMPT', Auth::user());

            return redirect()->route('tableau_de_bord.index')
                ->with('error', 'Accès refusé. Vous n\'avez pas les privilèges nécessaires pour accéder à cette zone.');
        }

        return $next($request);
    }
}