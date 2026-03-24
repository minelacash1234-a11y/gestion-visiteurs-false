<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CheckOpeningHours
{
    /**
     * Gère la restriction d'accès basée sur les horaires de la FCPB.
     * Cette version est 100% dynamique et réagit aux changements des paramètres.
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. EXCEPTION : On laisse toujours passer l'administrateur 
        // Indispensable pour modifier les horaires depuis l'interface même quand c'est "fermé".
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // 2. RÉCUPÉRATION DYNAMIQUE DEPUIS LA BASE DE DONNÉES
        // On récupère les valeurs que VOUS avez saisies dans l'interface "Paramètres".
        $open   = Setting::get('opening_time', '07:30');
        $close  = Setting::get('closing_time', '16:30');
        $pStart = Setting::get('pause_start', '12:30');
        $pEnd   = Setting::get('pause_end', '13:30');

        // Nettoyage de sécurité : transforme "06:00:00" en "06:00" pour que PHP compare bien les heures
        $open   = substr($open, 0, 5);
        $close  = substr($close, 0, 5);
        $pStart = substr($pStart, 0, 5);
        $pEnd   = substr($pEnd, 0, 5);

        // Heure actuelle forcée sur le fuseau du Burkina Faso
        $now = Carbon::now('Africa/Ouagadougou')->format('H:i');

        // 3. LOGIQUE DE BLOCAGE #1 : Matin et Soir
        // Si vous avez mis 06:00, et qu'il est 07:14, ($now < $open) est FAUX -> l'accès est autorisé.
        if ($now < $open || $now > $close) {
            return $this->abortAccess("L'établissement est fermé. Accès autorisé de $open à $close.");
        }

        // 4. LOGIQUE DE BLOCAGE #2 : Pause déjeuner
        // Si vous changez la pause dans les paramètres, ce message changera tout seul.
        if ($now >= $pStart && $now < $pEnd) {
            return $this->abortAccess("L'application est en pause déjeuner. Reprise prévue à $pEnd.");
        }

        return $next($request);
    }

    /**
     * Formate la réponse d'erreur (Redirection avec message ou JSON pour AJAX)
     */
    private function abortAccess($message)
    {
        // Si l'utilisateur clique sur "Enregistrer" (AJAX), on renvoie une erreur propre
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['error' => $message], 403);
        }

        // Sinon, on redirige vers le tableau de bord avec le message d'erreur
        // Le bandeau jaune dans le Layout affichera aussi la nouvelle heure grâce à Setting::get()
        return redirect()->route('tableau_de_bord.index')->with('error', $message);
    }
}