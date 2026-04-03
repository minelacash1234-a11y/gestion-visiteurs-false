<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Audit extends Model
{
    use HasFactory;

    /**
     * Les attributs qui ne sont pas assignables en masse.
     * On laisse vide pour permettre l'insertion de toutes les colonnes 
     * lors de la capture d'événements.
     */
    protected $guarded = [];

    /**
     * Le transtypage des attributs (Casting).
     * Indispensable pour manipuler les données JSON comme des tableaux PHP.
     */
    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime', // Ajouté pour la cohérence
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Relation avec l'utilisateur qui a effectué l'action.
     * Respecte la structure de la table users (Standard Laravel).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Système / Automate'
        ]);
    }

    /**
     * Relation polymorphique.
     * Permet de lier le log à n'importe quel modèle (Visiteur, RendezVous, Service, etc.)
     * Utilise les colonnes auditable_type et auditable_id.
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS DE PRÉSENTATION (Charte FCPB)
    |--------------------------------------------------------------------------
    */

    /**
     * Badge HTML pour l'événement (Style Vert et Blanc FCPB).
     */
    public function getEventBadgeAttribute(): string
    {
        $color = match($this->event) {
            'created' => 'success',
            'updated' => 'info',
            'deleted' => 'danger',
            default   => 'secondary'
        };

        $label = match($this->event) {
            'created' => 'CRÉATION',
            'updated' => 'MODIFICATION',
            'deleted' => 'SUPPRESSION',
            default   => strtoupper($this->event)
        };

        return sprintf('<span class="badge bg-%s rounded-pill">%s</span>', $color, $label);
    }
}