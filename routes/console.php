<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule; // Importation nécessaire pour la planification

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
*/

// Commande d'inspiration par défaut
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * PLANIFICATION DE LA SÉCURITÉ FCPB
 * Vérifie les dépassements de temps de visite toutes les minutes
 */
Schedule::command('visitor:check-timeout')->everyMinute();