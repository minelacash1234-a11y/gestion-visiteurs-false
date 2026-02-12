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
        // 1. CONFIGURATION NGROK & SIGNATURE (Résout l'erreur 403 Invalid Signature)
        if (!empty(config('app.url'))) {
            // Force l'URL racine pour que les signatures correspondent à l'adresse Ngrok
            URL::forceRootUrl(config('app.url'));
            
            // Force le protocole HTTPS si l'URL commence par https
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

        // 4. ENREGISTREMENT DES OBSERVERS
        if (class_exists(AuditObserver::class)) {
            Visiteur::observe(AuditObserver::class);
            RendezVous::observe(AuditObserver::class);
            Alerte::observe(AuditObserver::class);
        }

        // 5. PARTAGE GLOBAL DU COMPTEUR D'ALERTES (Sidebar FCPB)
        View::composer('layouts.principal', function ($view) {
            $alertesCount = 0;
            try {
                if (Schema::hasTable('alertes')) {
                    $alertesCount = Alerte::whereIn('statut', ['actif', 'en_cours'])->count();
                }
            } catch (\Exception $e) {
                $alertesCount = 0;
            }
            $view->with('alertes_count', $alertesCount);
        });

        // 6. PARAMÉTRAGE DE LA LOCALE
        config(['app.locale' => 'fr']);
        setlocale(LC_TIME, 'fr_FR.utf8');
        \Carbon\Carbon::setLocale('fr');
    }
}