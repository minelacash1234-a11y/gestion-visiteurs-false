<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Gère une requête entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login')->with('danger', 'Veuillez vous connecter pour accéder à cet espace.');
        }

        /** * 2. Vérifier si l'utilisateur possède le rôle 'admin'
         * Note : Assurez-vous que la colonne dans votre table 'users' s'appelle bien 'role'
         */
        if (Auth::user()->role !== 'admin') {
            // Si l'utilisateur n'est pas admin, on bloque l'accès avec une erreur 403
            abort(403, "Accès refusé : Vous n'avez pas les droits d'administrateur pour accéder à cette page.");
        }

        // Si tout est correct, on laisse passer la requête vers la page demandée
        return $next($request);
    }
}