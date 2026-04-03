<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les services dans le conteneur.
     */
    public function register(): void
    {
        //
    }

    /**
     * Déclenche les fonctionnalités au démarrage de l'application.
     */
    public function boot(): void
    {
        // 1. Sécurité : On vérifie si on est en mode console ou si la table n'existe pas
        // Ajout de try/catch autour du hasTable pour éviter les erreurs au déploiement
        try {
            if ($this->app->runningInConsole() || !Schema::hasTable('settings')) {
                return;
            }
        } catch (\Exception $e) {
            return;
        }

        try {
            // 2. Récupération via Cache (Nettoyé par le ParametreController lors de l'update)
            $settingsArray = Cache::rememberForever('app_settings_global', function () {
                return Setting::all()->pluck('value', 'key')->all();
            });

            // 3. Injection du Nom de l'institution (FCPB)
            // On vérifie 'nom_institution' (vu dans tes paramètres) et 'app_name'
            $appName = $settingsArray['nom_institution'] ?? $settingsArray['app_name'] ?? 'FCPB-Gestion';
            Config::set('app.name', $appName);

            // 4. Gestion du Logo
            // On s'assure que le chemin du logo est accessible
            if (isset($settingsArray['logo'])) {
                Config::set('app.logo', $settingsArray['logo']);
            }

            // 5. Configuration dynamique du mail
            if (isset($settingsArray['mail_from_address'])) {
                Config::set('mail.from.address', $settingsArray['mail_from_address']);
                Config::set('mail.from.name', $appName);
            }

            // 6. Injection des règles métiers (Horaires FCPB)
            // On définit les horaires de 07h30 à 16h30 avec pause 12h30-13h30
            Config::set('business.hours', [
                'start' => $settingsArray['start_hour'] ?? '07:30',
                'end'   => $settingsArray['end_hour'] ?? '16:30',
                'pause_start' => '12:30',
                'pause_end'   => '13:30',
            ]);

            // 7. Partage global avec toutes les vues Blade
            // IMPORTANT : On partage $settings pour que {{ $settings['logo'] }} fonctionne partout
            View::share('settings', $settingsArray);

            // 8. Constantes spécifiques (Numérotation et Notification)
            Config::set('business.start_index', $settingsArray['start_index'] ?? 1);
            Config::set('business.notification_file', 'rendez_vous_notification.blade.php');

        } catch (\Exception $e) {
            Log::error("Erreur SettingsServiceProvider : " . $e->getMessage());
        }
    }
}