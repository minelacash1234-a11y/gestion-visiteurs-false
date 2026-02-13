<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

// Modèles
use App\Models\User;
use App\Models\Visiteur;
use App\Models\RendezVous;
use App\Models\Alerte;
use App\Models\Setting; // Ajouté pour les paramètres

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
        // 1. CONFIGURATION NGROK & SIGNATURE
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

        // 5. PARTAGE GLOBAL DES PARAMÈTRES ET ALERTES (Sidebar & Layouts)
        // On utilise '*' pour que $settings soit disponible dans TOUTES les vues (y compris les mails)
        View::composer('*', function ($view) {
            $data = [];

            try {
                // Récupération des réglages (Logo, Couleurs, Horaires, etc.)
                if (Schema::hasTable('settings')) {
                    $data['settings'] = Setting::pluck('value', 'key')->toArray();
                }

                // Récupération du compteur d'alertes
                if (Schema::hasTable('alertes')) {
                    $data['alertes_count'] = Alerte::whereIn('statut', ['actif', 'en_cours'])->count();
                }
            } catch (\Exception $e) {
                $data['settings'] = [];
                $data['alertes_count'] = 0;
            }

            $view->with($data);
        });

        // 6. PARAMÉTRAGE DE LA LOCALE
        config(['app.locale' => 'fr']);
        setlocale(LC_TIME, 'fr_FR.utf8');
        \Carbon\Carbon::setLocale('fr');
    }
}