<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    /**
     * Les attributs assignables en masse.
     *
     * @var array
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
     * Récupérer la valeur d'un paramètre (avec mise en cache).
     * Usage: Setting::get('institution_name', 'Valeur par défaut')
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        // On utilise le cache pour éviter les requêtes SQL répétitives
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            
            if (!$setting) {
                return $default;
            }

            return self::castValue($setting->value, $setting->type);
        });
    }

    /**
     * Convertir la valeur selon le type défini (Cast).
     *
     * @param mixed $value
     * @param string $type
     * @return mixed
     */
    protected static function castValue($value, string $type)
    {
        return match ($type) {
            'boolean', 'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer', 'int'   => (int) $value,
            'json'            => json_decode($value, true),
            default           => $value,
        };
    }

    /**
     * Nettoyer le cache lorsqu'un paramètre est modifié.
     */
    protected static function booted()
    {
        static::updated(function ($setting) {
            Cache::forget("setting.{$setting->key}");
        });

        static::deleted(function ($setting) {
            Cache::forget("setting.{$setting->key}");
        });
    }
}