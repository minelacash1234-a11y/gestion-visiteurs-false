<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // INDISPENSABLE
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Correction de la pagination : Utilise Bootstrap 5 au lieu de Tailwind
        Paginator::useBootstrapFive();

        // 2. Configuration de la langue pour les dates (Ex: 31 janvier 2026)
        config(['app.locale' => 'fr']);
        Carbon::setLocale('fr');

        // 3. Sécurité pour les longueurs de chaînes en base de données
        Schema::defaultStringLength(191);
    }
}