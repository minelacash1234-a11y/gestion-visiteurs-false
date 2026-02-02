<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Liste des champs à ne jamais enregistrer dans les logs (RGPD / Sécurité).
     */
    protected static array $sensitiveFields = [
        'password', 
        'remember_token', 
        'two_factor_secret', 
        'two_factor_recovery_codes'
    ];

    /**
     * Enregistre une action dans le journal d'audit.
     *
     * @param string $action Nom de l'action (ex: 'VISITE_CREATION', 'USER_BLOCK')
     * @param Model|null $model L'instance du modèle concerné
     * @param array|null $old Données avant modification
     * @param array|null $new Données après modification
     */
    public static function log(string $action, ?Model $model = null, ?array $old = null, ?array $new = null): void
    {
        // Nettoyage des données sensibles
        $old = $old ? self::filterSensitiveData($old) : null;
        $new = $new ? self::filterSensitiveData($new) : null;

        AuditLog::create([
            'user_id'    => Auth::id(), // ID de l'agent connecté
            'action'     => strtoupper($action),
            'model_type' => $model ? get_class($model) : null,
            'model_id'   => $model ? $model->getKey() : null,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Déclenche un log automatique basé sur les changements détectés d'un modèle.
     * Pratique pour les mises à jour (Update).
     */
    public static function logUpdate(string $action, Model $model): void
    {
        $changes = $model->getChanges();
        $original = array_intersect_key($model->getOriginal(), $changes);

        if (!empty($changes)) {
            self::log($action, $model, $original, $changes);
        }
    }

    /**
     * Supprime les champs sensibles des tableaux de données.
     */
    protected static function filterSensitiveData(array $data): array
    {
        return array_diff_key($data, array_flip(self::$sensitiveFields));
    }
}