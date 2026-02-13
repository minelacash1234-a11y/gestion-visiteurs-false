<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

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
     * Récupérer la valeur d'un paramètre (avec mise en cache).
     * Usage: Setting::get('institution_name', 'FCPB')
     */
    public static function get(string $key, $default = null)
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            
            if (!$setting) {
                return $default;
            }

            // Correction PHP 8.4 : On assure que le type passé n'est jamais null
            return self::castValue($setting->value, $setting->type ?? 'string');
        });
    }

    /**
     * Convertir la valeur selon le type défini.
     * Le type est nullable (?string) pour éviter les crashs de typage strict.
     */
    protected static function castValue($value, ?string $type)
    {
        if (is_null($value)) return null;

        // Fallback si le type n'est pas renseigné en base
        $type = $type ?? 'string';

        return match ($type) {
            'boolean', 'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer', 'int'  => (int) $value,
            'json'            => json_decode($value, true),
            // Les types 'time', 'color', 'image', 'string' retournent la valeur brute
            default           => $value,
        };
    }

    /**
     * Nettoyer le cache automatiquement.
     */
    protected static function booted()
    {
        static::saved(function ($setting) {
            Cache::forget("setting.{$setting->key}");
        });

        static::deleted(function ($setting) {
            Cache::forget("setting.{$setting->key}");
        });
    }
}