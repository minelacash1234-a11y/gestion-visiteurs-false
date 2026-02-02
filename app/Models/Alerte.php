<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Alerte extends Model
{
    use HasFactory;

    protected $table = 'alertes';

    protected $fillable = [
        'visite_id',
        'type_alerte',     // 'retard', 'badge_oublie', 'blacklist', etc.
        'niveau_priorite', // Correction : Ajout de la virgule manquante ici
        'message',
        'motif_escalade',  
        'est_resolue',
        'resolue_par',
        'resolue_at'
    ];

    protected $casts = [
        'est_resolue' => 'boolean',
        'resolue_at'  => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | SCOPES (Filtrage facile : Alerte::critiques()->get())
    |--------------------------------------------------------------------------
    */

    public function scopeCritiques(Builder $query)
    {
        return $query->where('niveau_priorite', 'critique')->where('est_resolue', false);
    }

    public function scopeEnAttente(Builder $query)
    {
        return $query->where('est_resolue', false);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function visite(): BelongsTo
    {
        return $this->belongsTo(Visite::class, 'visite_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolue_par');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function marquerCommeResolue(?int $userId = null): bool
    {
        return $this->update([
            'est_resolue' => true,
            'resolue_par' => $userId ?? Auth::id(),
            'resolue_at'  => now(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (Formatting UI pour Blade)
    |--------------------------------------------------------------------------
    */

    // Accesseur pour la couleur (Ex: $alerte->priorite_color)
    public function getPrioriteColorAttribute(): string
    {
        return match($this->niveau_priorite) {
            'critique' => 'danger',
            'moyen'    => 'warning',
            default    => 'info',
        };
    }

    // Accesseur pour le texte (Ex: $alerte->label_type)
    public function getLabelTypeAttribute(): string
    {
        return match($this->type_alerte) {
            'retard'          => 'Retard de sortie',
            'badge_oublie'    => 'Badge non restitué',
            'blacklist'       => 'Individu banni',
            'escalade'        => 'Alerte escaladée',
            default           => 'Alerte Système',
        };
    }
}