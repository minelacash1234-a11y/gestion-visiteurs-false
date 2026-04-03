<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id', 
        'action', 
        'details',
        'table_name', 
        'record_id', 
        'old_values', 
        'new_values', 
        'ip_address', 
        'user_agent'
    ];

    protected $casts = [
        'old_values' => 'json',
        'new_values' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Relation vers l'utilisateur.
     * IMPORTANT : On s'assure que si l'utilisateur existe, on récupère ses infos.
     */
    public function user(): BelongsTo
    {
        // On lie au modèle Utilisateur. 
        // withDefault garantit qu'on ne plante pas si l'utilisateur est supprimé.
        return $this->belongsTo(Utilisateur::class, 'user_id')->withDefault([
            'nom' => 'SYSTÈME',
            'prenom' => '',
            'name' => 'SYSTÈME'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */

    /**
     * Récupère le nom complet de la personne de manière propre.
     * À utiliser dans la vue : {{ $log->user_full_name }}
     */
    protected function userFullName(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->user_id) return 'SYSTÈME';
                
                // On tente de combiner nom et prenom, sinon on prend name, sinon SYSTÈME
                $user = $this->user;
                if ($user->nom || $user->prenom) {
                    return trim($user->nom . ' ' . $user->prenom);
                }
                return $user->name ?? 'SYSTÈME';
            }
        );
    }

    /**
     * Badge de couleur dynamique.
     */
    protected function actionBadge(): Attribute
    {
        return Attribute::make(
            get: function () {
                $action = strtolower($this->action);
                
                $color = match(true) {
                    str_contains($action, 'créé'), str_contains($action, 'entrée'), str_contains($action, 'ajout') => 'success',
                    str_contains($action, 'modifié'), str_contains($action, 'maj'), str_contains($action, 'update') => 'info',
                    str_contains($action, 'supprimé'), str_contains($action, 'bloqué'), str_contains($action, 'delete') => 'danger',
                    str_contains($action, 'sortie'), str_contains($action, 'terminée') => 'primary',
                    default => 'secondary'
                };

                return sprintf(
                    '<span class="badge bg-%s px-2 rounded-pill text-uppercase" style="font-size: 0.7rem; font-weight:700;">%s</span>', 
                    $color, 
                    str_replace('_', ' ', $this->action)
                );
            }
        );
    }

    protected function detailsShort(): Attribute
    {
        return Attribute::make(
            get: fn () => \Illuminate\Support\Str::limit($this->details, 60, '...'),
        );
    }
}