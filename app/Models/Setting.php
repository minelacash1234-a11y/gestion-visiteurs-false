<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\{Cache, Schema, Log};
use Carbon\Carbon;

class Setting extends Model
{
    protected $fillable = [
        'key', 
        'value', 
        'group', 
        'type', 
        'label', 
        'description'
    ];

    /**
     * MÉTHODE DE MISE À JOUR OU CRÉATION (SETTER)
     */
    public static function set(string $key, $value, ?string $type = null, string $group = 'general')
    {
        $existing = self::where('key', $key)->first();
        $type = strtolower($type ?? ($existing->type ?? 'string'));
        $group = ($group === 'general' && $existing) ? $existing->group : $group;

        $valueToSave = $value;

        // 1. Conversion Booléenne stricte
        if (in_array($type, ['boolean', 'bool'])) {
            $valueToSave = in_array($value, [1, '1', true, 'true', 'on', 'yes'], true) ? '1' : '0';
        }

        // 2. Gestion JSON automatique
        if (is_array($value) || is_object($value)) {
            $valueToSave = json_encode($value);
            $type = 'json';
        }

        // 3. Sauvegarde
        $setting = self::updateOrCreate(
            ['key' => $key],
            [
                'value' => (string) $valueToSave,
                'type'  => $type,
                'group' => $group
            ]
        );

        return $setting;
    }

    /**
     * RÉCUPÉRATION DYNAMIQUE AVEC CACHE (GETTER)
     */
    public static function get(string $key, $default = null)
    {
        // Vérification de l'existence de la table (Cache 24h)
        if (!Cache::has("table_exists_settings")) {
            if (!Schema::hasTable('settings')) return $default;
            Cache::put("table_exists_settings", true, 86400);
        }

        // Récupération via Cache Forever
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            try {
                $setting = self::where('key', $key)->first();
                if (!$setting) return $default;

                return self::castValue($setting->value, $setting->type ?? 'string');
            } catch (\Exception $e) {
                Log::error("Erreur paramètre {$key} : " . $e->getMessage());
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

        return match (strtolower($type)) {
            'boolean', 'bool' => in_array($value, [1, '1', true, 'true', 'on', 'yes']),
            'integer', 'int'  => (int) $value,
            'float', 'double' => (float) $value,
            'json'            => $this->isJson($value) ? json_decode($value, true) : $value,
            'time', 'hour'    => !empty($value) ? Carbon::parse($value)->format('H:i') : $value,
            default           => $value, 
        };
    }

    /**
     * ÉVÉNEMENTS : Nettoyage automatique du cache
     */
    protected static function booted()
    {
        static::saved(fn($setting) => static::clearSettingCache($setting->key));
        static::deleted(fn($setting) => static::clearSettingCache($setting->key));
    }

    public static function clearSettingCache(string $key)
    {
        Cache::forget("setting.{$key}");
        
        // Au lieu de flush(), on peut invalider un tag de cache si configuré
        // Ou vider les caches de vues uniquement si nécessaire
    }

    private static function isJson($string) {
        if (!is_string($string)) return false;
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }
}