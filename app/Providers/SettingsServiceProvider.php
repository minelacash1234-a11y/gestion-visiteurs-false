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
        // 1. Sécurité : On vérifie si on est en mode console (migration) ou si la table n'existe pas encore
        if ($this->app->runningInConsole() || !Schema::hasTable('settings')) {
            return;
        }

        try {
            // 2. Récupération optimisée via Cache (durée infinie, nettoyé par le ParametreController)
            $settings = Cache::rememberForever('app_settings_global', function () {
                return Setting::all(['key', 'value', 'type'])->keyBy('key');
            });

            // 3. Transformation en tableau simple pour un usage facile : $settings['app_name']
            $settingsArray = $settings->mapWithKeys(function ($item) {
                return [$item->key => $item->value];
            })->all();

            // 4. Injection dans les configurations natives de Laravel (Runtime Config)
            // Cela permet d'utiliser config('app.name') même si la valeur vient de la BDD
            if (isset($settingsArray['app_name'])) {
                Config::set('app.name', $settingsArray['app_name']);
            }

            // Configuration dynamique du mail si les réglages existent
            if (isset($settingsArray['mail_from_address'])) {
                Config::set('mail.from.address', $settingsArray['mail_from_address']);
                Config::set('mail.from.name', $settingsArray['app_name'] ?? 'WAOUGO');
            }

            // 5. Partage global avec toutes les vues Blade
            // Usage : {{ $settings['logo_path'] }} ou {{ $settings['start_hour'] }}
            View::share('settings', $settingsArray);

            // 6. Injection de constantes métiers basées sur vos instructions
            // Numérotation commence à 1 [cite: 2026-01-31]
            Config::set('business.start_index', $settingsArray['start_index'] ?? 1);
            
            // Fichier de notification par défaut [cite: 2026-02-09]
            Config::set('business.notification_file', $settingsArray['mail_template'] ?? 'rendez_vous_notification.blade.php');

        } catch (\Exception $e) {
            // En cas d'erreur (ex: DB pas encore migrée), on log sans bloquer l'application
            Log::error("Erreur SettingsServiceProvider : " . $e->getMessage());
        }
    }
}