<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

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
        // SÉCURITÉ : Si la table n'existe pas ou MySQL est injoignable, on retourne le défaut immédiatement
        // Cela évite la boucle infinie et le chargement dans le vide.
        try {
            if (!Schema::hasTable('settings')) {
                return $default;
            }
        } catch (\Exception $e) {
            return $default;
        }

        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            
            if (!$setting) {
                return $default;
            }

            // Utilisation du type stocké ou 'string' par défaut
            return self::castValue($setting->value, $setting->type ?? 'string');
        });
    }

    /**
     * Convertir la valeur selon le type défini.
     */
    protected static function castValue($value, ?string $type)
    {
        if (is_null($value)) return null;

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
     * Nettoyer le cache automatiquement lors des modifications.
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