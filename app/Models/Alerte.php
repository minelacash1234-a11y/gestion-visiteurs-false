<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alerte extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés massivement.
     * Inclus les colonnes détectées en base de données pour éviter l'erreur 1364.
     */
    protected $fillable = [
        'titre',          // Optionnel selon votre migration
        'description',    // Optionnel selon votre migration
        'message',        // CHAMP CRITIQUE : requis par votre base de données
        'type',           // travaux, maintenance, danger_modere, exercice
        'priorite',       // normale, haute
        'statut',         // actif, resolu
        'est_resolue',    // CHAMP CRITIQUE : requis par votre base de données
        'visite_id',      // CHAMP CRITIQUE : requis par votre base de données (nullable)
        'salle_id',       // Zone concernée
        'user_id',        // Auteur de l'alerte
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'est_resolue' => 'boolean',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    // =========================================================================
    // RELATIONS
    // =========================================================================

    /**
     * Obtenir la salle ou zone concernée par l'alerte.
     */
    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    /**
     * Obtenir l'utilisateur (agent/admin) qui a créé l'alerte.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtenir la visite liée (si applicable).
     */
    public function visite(): BelongsTo
    {
        return $this->belongsTo(Visite::class);
    }

    // =========================================================================
    // SCOPES (Filtres réutilisables)
    // =========================================================================

    /**
     * Scope pour récupérer uniquement les alertes non résolues.
     */
    public function scopeActif($query)
    {
        return $query->where('est_resolue', false);
    }

    /**
     * Scope pour récupérer les alertes par priorité haute.
     */
    public function scopeCritique($query)
    {
        return $query->where('priorite', 'haute');
    }

    // =========================================================================
    // ACCESSEURS
    // =========================================================================

    /**
     * Récupérer une version formatée du type pour l'affichage.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'travaux' => '🚧 Travaux',
            'maintenance' => '🛠️ Maintenance',
            'danger_modere' => '⚠️ Vigilance',
            'exercice' => '🔔 Exercice',
            default => '🔔 Information',
        };
    }
}