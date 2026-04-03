<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
     * Booted : Gestion automatique de l'auteur et du Journal d'Audit.
     */
    protected static function booted()
    {
        // 1. REMPLISSAGE AUTOMATIQUE DE L'USER_ID
        static::creating(function ($alerte) {
            if (Auth::check() && !$alerte->user_id) {
                $alerte->user_id = Auth::id();
            }
        });

        // 2. JOURNAL D'AUDIT : CRÉATION
        static::created(function ($alerte) {
            self::logAction('ALERTE_CRÉÉE', "Nouvelle alerte : {$alerte->titre} (Type: {$alerte->type})");
        });

        // 3. JOURNAL D'AUDIT : MODIFICATION (Ex: Résolution d'alerte)
        static::updated(function ($alerte) {
            $statusText = $alerte->est_resolue ? "RÉSOLUE" : "MODIFIÉE";
            self::logAction('ALERTE_MAJ', "Alerte '{$alerte->titre}' marquée comme {$statusText}");
        });

        // 4. JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($alerte) {
            self::logAction('ALERTE_SUPPRIMÉE', "Suppression de l'alerte : {$alerte->titre}");
        });
    }

    /**
     * Enregistrement dans la table audit_logs (Standard FCPB)
     */
    protected static function logAction($action, $details)
    {
        DB::table('audit_logs')->insert([
            'user_id'    => Auth::id(),
            'action'     => $action,
            'details'    => $details,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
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

    public function getPrioriteBadgeAttribute(): string
    {
        if ($this->priorite === 'haute') {
            return '<span class="badge bg-danger border border-light shadow-sm"><i class="bi bi-lightning-fill"></i> HAUTE</span>';
        }
        return '<span class="badge bg-success-subtle text-success border border-success">NORMALE</span>';
    }
}