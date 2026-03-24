<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class Setting extends Model
{
    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'key', 
        'value', 
        'group', 
        'type', 
        'label', 
        'description'
    ];

    /**
     * MÉTHODE DE MISE À JOUR OU CRÉATION (INDISPENSABLE POUR TINKER)
     * Cette méthode permet d'enregistrer une valeur simplement.
     */
    public static function set(string $key, $value, string $type = 'string')
    {
        // On nettoie la valeur si c'est une chaîne pour éviter les bugs d'espaces
        $valueToSave = is_string($value) ? trim($value) : $value;

        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $valueToSave,
                'type'  => $type
            ]
        );
    }

    /**
     * RÉCUPÉRATION DYNAMIQUE AVEC CACHE
     */
    public static function get(string $key, $default = null)
    {
        // Sécurité : évite les erreurs si la table n'existe pas encore (ex: migration)
        try {
            if (!Schema::hasTable('settings')) {
                return $default;
            }
        } catch (\Exception $e) {
            return $default;
        }

        // Utilisation du cache permanent (nettoyé par booted() ci-dessous)
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            try {
                $setting = self::where('key', $key)->first();
                
                if (!$setting) {
                    return $default;
                }

                // Conversion dynamique selon le type
                return self::castValue($setting->value, $setting->type ?? 'string');
                
            } catch (\Exception $e) {
                Log::error("Erreur récupération paramètre {$key} : " . $e->getMessage());
                return $default;
            }
        });
    }

    /**
     * CONVERSION DE TYPE (CASTING)
     */
    protected static function castValue($value, string $type)
    {
        if ($value === null) return null;

        return match ($type) {
            'boolean', 'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer', 'int'  => (int) $value,
            'json'            => is_string($value) ? json_decode($value, true) : $value,
            'float', 'double' => (float) $value,
            default           => $value, 
        };
    }

    /**
     * ÉVÉNEMENTS DU MODÈLE (AUTO-CLEAN)
     */
    protected static function booted()
    {
        // Lorsqu'on enregistre une modification (Update ou Create)
        static::saved(function ($setting) {
            self::clearSettingCache($setting->key);
        });

        // Lorsqu'on supprime un paramètre
        static::deleted(function ($setting) {
            self::clearSettingCache($setting->key);
        });
    }

    /**
     * NETTOYAGE DU CACHE
     */
    protected static function clearSettingCache(string $key)
    {
        // 1. Supprime la valeur précise
        Cache::forget("setting.{$key}");
        
        // 2. Supprime le cache groupé utilisé par le Middleware
        Cache::forget('app_opening_hours'); 

        Log::info("Action effectuée : Paramètre '{$key}' mis à jour et caches vidés.");
    }
}