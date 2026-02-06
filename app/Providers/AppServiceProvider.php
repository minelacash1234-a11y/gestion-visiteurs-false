<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; 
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
        // Cela résout les problèmes d'affichage des boutons de navigation
        Paginator::useBootstrapFive();

        // 2. Configuration de la langue et du fuseau horaire
        // Indispensable pour l'affichage des dates dans les rapports (ex: "Il y a 2 minutes")
        config(['app.locale' => 'fr']);
        Carbon::setLocale('fr');
        date_default_timezone_set('Africa/Abidjan'); // Ajustez selon votre zone (ex: 'Europe/Paris')

        // 3. Sécurité pour les longueurs de chaînes SQL
        // Évite les erreurs "Index column size too large" sur d'anciennes versions de MySQL/MariaDB
        Schema::defaultStringLength(191);
    }
}