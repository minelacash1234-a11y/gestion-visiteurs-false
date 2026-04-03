<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Cache;

// Modèles
use App\Models\User;
use App\Models\Visiteur;
use App\Models\RendezVous;
use App\Models\Alerte;
use App\Models\Setting;

// Observers
use App\Observers\AuditObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 1. CONFIGURATION NGROK & SSL (Sécurité HTTPS)
        if (!empty(config('app.url'))) {
            URL::forceRootUrl(config('app.url'));
            if (str_starts_with(config('app.url'), 'https')) {
                URL::forceScheme('https');
            }
        }

        // 2. CONFIGURATION DE LA PAGINATION
        Paginator::useBootstrapFive();

        // 3. SÉCURITÉ & AUTORISATIONS
        Gate::define('admin-only', function (User $user) {
            return $user->role === 'admin';
        });

        // 4. ENREGISTREMENT DES OBSERVERS (Traçabilité Audit)
        if (class_exists(AuditObserver::class)) {
            Visiteur::observe(AuditObserver::class);
            RendezVous::observe(AuditObserver::class);
            Alerte::observe(AuditObserver::class);
        }

        // 5. PARAMÉTRAGE DE LA LOCALE & TIMEZONE (FCPB)
        config(['app.locale' => 'fr']);
        date_default_timezone_set('Africa/Ouagadougou');
        \Carbon\Carbon::setLocale('fr');

        // 6. PARTAGE GLOBAL DES PARAMÈTRES (Optimisé)
        View::composer('*', function ($view) {
            try {
                // On récupère les réglages. Si on modifie en base, il faudra vider le cache 
                // via Cache::forget('app_settings_global') dans le contrôleur.
                $settings = Cache::remember('app_settings_global', 3600, function () {
                    if (Schema::hasTable('settings')) {
                        return Setting::pluck('value', 'key')->toArray();
                    }
                    return [];
                });

                // Compteur d'alertes en temps réel
                $alertesCount = 0;
                if (Schema::hasTable('alertes')) {
                    $alertesCount = Alerte::whereIn('statut', ['actif', 'en_cours'])->count();
                }

                $view->with([
                    'appSettings' => $settings,
                    'alertes_count' => $alertesCount,
                    // Permet d'accéder directement au pied de page dans le layout
                    'footer_text' => $settings['footer_text'] ?? '© 2026 FCPB - Tous droits réservés'
                ]);

            } catch (\Exception $e) {
                $view->with([
                    'appSettings' => [],
                    'alertes_count' => 0,
                    'footer_text' => '© 2026 FCPB'
                ]);
            }
        });
    }
}