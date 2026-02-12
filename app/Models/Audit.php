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
     * On utilise un tableau vide pour tout autoriser via l'Observer.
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
    ];

    /**
     * Relation avec l'utilisateur qui a effectué l'action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation polymorphique.
     * Permet de lier le log à n'importe quel modèle (Visiteur, RendezVous, etc.)
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }
}