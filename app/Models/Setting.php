<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\{Cache, Schema, Log, Auth, DB};
use Carbon\Carbon;

class Setting extends Model
{
    use HasFactory;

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
        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => (string) $valueToSave,
                'type'  => $type,
                'group' => $group
            ]
        );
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
     * CONVERSION DE TYPE (CASTING) - FIX: static method
     */
    protected static function castValue($value, string $type)
    {
        if ($value === null) return null;

        return match (strtolower($type)) {
            'boolean', 'bool' => in_array($value, [1, '1', true, 'true', 'on', 'yes']),
            'integer', 'int'  => (int) $value,
            'float', 'double' => (float) $value,
            'json'            => self::isJson($value) ? json_decode($value, true) : $value,
            'time', 'hour'    => !empty($value) ? Carbon::parse($value)->format('H:i') : $value,
            default           => $value, 
        };
    }

    /**
     * ÉVÉNEMENTS : Nettoyage cache et Journal d'Audit
     */
    protected static function booted()
    {
        static::saved(function ($setting) {
            static::clearSettingCache($setting->key);
            
            // Journal d'audit FCPB
            DB::table('audit_logs')->insert([
                'user_id'    => Auth::id(),
                'action'     => 'CONFIG_MAJ',
                'details'    => "Paramètre système modifié : {$setting->key}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        static::deleted(fn($setting) => static::clearSettingCache($setting->key));
    }

    public static function clearSettingCache(string $key)
    {
        Cache::forget("setting.{$key}");
    }

    private static function isJson($string) {
        if (!is_string($string)) return false;
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }
}