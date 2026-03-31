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

        // 2. CONFIGURATION DE LA PAGINATION (Bootstrap 5 pour vos tableaux)
        Paginator::useBootstrapFive();

        // 3. SÉCURITÉ & AUTORISATIONS
        Gate::define('admin-only', function (User $user) {
            return $user->role === 'admin';
        });

        // 4. ENREGISTREMENT DES OBSERVERS (Traçabilité Audit)
        // Vérifie si la classe existe pour éviter les erreurs au lancement
        if (class_exists(AuditObserver::class)) {
            Visiteur::observe(AuditObserver::class);
            RendezVous::observe(AuditObserver::class);
            Alerte::observe(AuditObserver::class);
        }

        // 5. PARTAGE GLOBAL DES PARAMÈTRES (Optimisé avec Cache)
        View::composer('*', function ($view) {
            try {
                // Utilisation du Cache pour les performances (60 minutes ou jusqu'à modif)
                $settings = Cache::remember('app_settings_global', 3600, function () {
                    if (Schema::hasTable('settings')) {
                        return Setting::pluck('value', 'key')->toArray();
                    }
                    return [];
                });

                // Compteur d'alertes (temps réel, donc pas de cache long ici)
                $alertesCount = 0;
                if (Schema::hasTable('alertes')) {
                    $alertesCount = Alerte::whereIn('statut', ['actif', 'en_cours'])->count();
                }

                $view->with([
                    'appSettings' => $settings, // Renommé pour éviter les conflits
                    'alertes_count' => $alertesCount
                ]);

            } catch (\Exception $e) {
                $view->with([
                    'appSettings' => [],
                    'alertes_count' => 0
                ]);
            }
        });

        // 6. PARAMÉTRAGE DE LA LOCALE (FCPB en Français)
        config(['app.locale' => 'fr']);
        date_default_timezone_set('Africa/Ouagadougou'); // Fuseau horaire FCPB
        \Carbon\Carbon::setLocale('fr');
    }
}