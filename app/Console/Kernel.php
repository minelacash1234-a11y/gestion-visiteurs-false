<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Définir la planification des commandes de l'application.
     * C'est ici que nous automatisons les tâches répétitives.
     */
    protected function schedule(Schedule $schedule): void
    {
        // 1. Nettoyage du journal d'audit
        // S'exécute le premier jour de chaque mois à 01h00 du matin
        // Cela permet de garder la base de données légère pour la FCPB
        $schedule->command('audit:clean --months=6')->monthlyOn(1, '01:00');

        // Optionnel : Nettoyage des jetons de réinitialisation de mot de passe expirés
        $schedule->command('auth:clear-resets')->daily();
    }

    /**
     * Enregistrer les commandes pour l'application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}