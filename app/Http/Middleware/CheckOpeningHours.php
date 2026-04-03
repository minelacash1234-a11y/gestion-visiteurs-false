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
        if ($request->is('reservations-salles*') || $request->is('locaux*')) {
            return $next($request);
        }

        // 3. RÉCUPÉRATION DYNAMIQUE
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
        $dayOfWeek = $nowObj->dayOfWeek;

        // --- LOGIQUE DE NAVIGATION (Lecture Seule) ---
        // Si nous sommes en période de restriction (Week-end, Hors-horaires ou Pause)
        $isWeekend = ($blockWeekend && in_array($dayOfWeek, [0, 6]));
        $isOutsideHours = ($now < $open || $now >= $close);
        $isPause = ($now >= $pStart && $now < $pEnd);

        if ($isWeekend || $isOutsideHours || $isPause) {
            // Définition du message selon le cas
            $msg = "Accès restreint : Le bureau est fermé.";
            if ($isPause) $msg = "L'application est en mode pause déjeuner ($pStart - $pEnd).";
            if ($isWeekend) $msg = "L'établissement est fermé le week-end.";

            // APPEL À LA MÉTHODE DE FILTRAGE
            return $this->abortAccess($request, $next, $msg);
        }

        return $next($request);
    }

    /**
     * CORRECTION : Filtre les actions selon la méthode HTTP
     */
    private function abortAccess(Request $request, Closure $next, $message)
    {
        // Si c'est une simple consultation (GET), on laisse passer pour voir le menu/les listes
        if ($request->isMethod('get')) {
            // On peut ajouter un message flash pour prévenir que l'ajout est bloqué
            session()->flash('info', $message . " Les enregistrements sont suspendus.");
            return $next($request);
        }

        // Pour les actions d'écriture (POST, PUT, DELETE, AJAX)
        if ($request->ajax() || $request->wantsJson() || $request->isMethod('post') || $request->isMethod('put') || $request->isMethod('delete')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'status' => 'error',
                    'message' => $message
                ], 403);
            }

            // Retour arrière avec message d'erreur pour les formulaires classiques
            return redirect()->back()->with('error', $message);
        }

        return $next($request);
    }
}