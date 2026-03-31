<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Carbon\Carbon;

class CheckOpeningHours
{
    /**
     * Gère la restriction d'accès basée sur les horaires de la FCPB.
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. EXCEPTION : L'administrateur a toujours accès
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // 2. EXCEPTION : Les réservations de salles et locaux sont TOUJOURS accessibles
        // On vérifie si l'URL contient 'reservations-salles' ou 'locaux'
        if ($request->is('reservations-salles*') || $request->is('locaux*')) {
            return $next($request);
        }

        // 3. RÉCUPÉRATION DYNAMIQUE (Utilise Setting::get qui est maintenant auto-nettoyé)
        $open   = Setting::get('opening_time', '09:00');
        $close  = Setting::get('closing_time', '16:00');
        $pStart = Setting::get('pause_start', '12:30');
        $pEnd   = Setting::get('pause_end', '13:30');
        
        $blockWeekend = Setting::get('block_weekend', true);

        // Formatage de sécurité "HH:mm"
        $open   = is_string($open) ? substr($open, 0, 5) : '09:00';
        $close  = is_string($close) ? substr($close, 0, 5) : '16:00';
        $pStart = is_string($pStart) ? substr($pStart, 0, 5) : '12:30';
        $pEnd   = is_string($pEnd) ? substr($pEnd, 0, 5) : '13:30';

        // Heure actuelle au Burkina Faso
        $nowObj = Carbon::now('Africa/Ouagadougou');
        $now = $nowObj->format('H:i');
        $dayOfWeek = $nowObj->dayOfWeek; // 0 (dimanche) à 6 (samedi)

        // 4. LOGIQUE : Week-end (Samedi = 6, Dimanche = 0)
        if ($blockWeekend && in_array($dayOfWeek, [0, 6])) {
            return $this->abortAccess("L'établissement est fermé le week-end. Reprise prévue le lundi à $open.");
        }

        // 5. LOGIQUE : Amplitude Horaire (Ouverture / Fermeture)
        // Correction : On bloque si $now est strictement inférieur à $open
        if ($now < $open || $now >= $close) {
            return $this->abortAccess("Accès restreint : Le bureau est actuellement fermé. Ouverture à $open.");
        }

        // 6. LOGIQUE : Pause déjeuner
        if ($now >= $pStart && $now < $pEnd) {
            return $this->abortAccess("L'application est en mode pause déjeuner ($pStart - $pEnd). Reprise à $pEnd.");
        }

        return $next($request);
    }

    /**
     * Formate la réponse d'erreur (Redirection ou JSON pour AJAX)
     */
    private function abortAccess($message)
    {
        // Pour les appels AJAX ou les soumissions de formulaires (POST)
        if (request()->ajax() || request()->wantsJson() || request()->isMethod('post')) {
            return response()->json([
                'success' => false,
                'status' => 'error',
                'message' => $message
            ], 403);
        }

        // Détermination de la route de repli
        // On essaie de retourner vers le dashboard agent
        $targetRoute = Route::has('tableau_de_bord.index') ? 'tableau_de_bord.index' : 'login';
        
        // Sécurité anti-boucle : si on est déjà sur le dashboard, on affiche une vue d'erreur 403
        if (Route::currentRouteName() == $targetRoute) {
            return response()->view('errors.403', ['message' => $message], 403);
        }

        return redirect()->route($targetRoute)->with('error', $message);
    }
}