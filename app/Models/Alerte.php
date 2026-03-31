<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Alerte extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés massivement.
     */
    protected $fillable = [
        'titre',          // Requis par la migration (Objet)
        'description',    
        'message',        // Détails de l'intervention
        'type',           // Enum: travaux, maintenance, danger_modere, exercice, securite
        'priorite',       // Enum: normale, haute
        'statut',         // Enum: actif, resolu, ignore
        'est_resolue',    
        'visite_id',      
        'salle_id',       
        'user_id',        
    ];

    /**
     * Valeurs par défaut pour éviter les erreurs SQL 1364.
     */
    protected $attributes = [
        'type' => 'maintenance',
        'priorite' => 'normale',
        'statut' => 'actif',
        'est_resolue' => false,
    ];

    /**
     * Casts des types de données.
     */
    protected $casts = [
        'est_resolue' => 'boolean',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /**
     * Auto-remplissage de l'auteur lors de la création via l'interface.
     */
    protected static function booted()
    {
        static::creating(function ($alerte) {
            if (Auth::check() && !$alerte->user_id) {
                $alerte->user_id = Auth::id();
            }
        });
    }

    // =========================================================================
    // RELATIONS (Sécurisées avec withDefault)
    // =========================================================================

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id')->withDefault([
            'nom' => 'Ensemble du bâtiment'
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Système / Automate'
        ]);
    }

    public function visite(): BelongsTo
    {
        return $this->belongsTo(Visite::class, 'visite_id');
    }

    // =========================================================================
    // SCOPES (Pour les statistiques du Dashboard)
    // =========================================================================

    public function scopeActif($query)
    {
        return $query->where('est_resolue', false);
    }

    public function scopeCritique($query)
    {
        return $query->where('priorite', 'haute');
    }

    // =========================================================================
    // ACCESSEURS (Formatting Blade)
    // =========================================================================

    /**
     * Badge HTML pour le type (Design Bootstrap).
     */
    public function getTypeBadgeAttribute(): string
    {
        $config = match($this->type) {
            'travaux'       => ['class' => 'bg-info', 'label' => '🚧 Travaux'],
            'maintenance'   => ['class' => 'bg-secondary', 'label' => '🛠️ Maintenance'],
            'danger_modere' => ['class' => 'bg-warning text-dark', 'label' => '⚠️ Vigilance'],
            'exercice'      => ['class' => 'bg-dark', 'label' => '🔔 Exercice'],
            'securite'      => ['class' => 'bg-danger', 'label' => '🛡️ Sécurité'],
            default         => ['class' => 'bg-primary', 'label' => '🔔 Info'],
        };

        return sprintf('<span class="badge %s rounded-pill">%s</span>', $config['class'], $config['label']);
    }

    /**
     * Badge HTML pour la priorité.
     */
    public function getPrioriteBadgeAttribute(): string
    {
        if ($this->priorite === 'haute') {
            return '<span class="badge bg-danger border border-light shadow-sm"><i class="bi bi-lightning-fill"></i> HAUTE</span>';
        }
        return '<span class="badge bg-success-subtle text-success border border-success">NORMALE</span>';
    }
}