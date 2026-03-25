<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    use HasFactory;

    /**
     * Les attributs pouvant être assignés massivement.
     */
    protected $fillable = [
        'visite_id',
        'agent_id',
        'accueil',
        'rapidite',
        'satisfaction_globale',
        'commentaire',
    ];

    /**
     * Conversion des types d'attributs.
     */
    protected $casts = [
        'accueil'              => 'integer',
        'rapidite'             => 'integer',
        'satisfaction_globale' => 'integer',
        'created_at'           => 'datetime',
        'updated_at'           => 'datetime',
    ];

    /**
     * Attributs virtuels ajoutés automatiquement au modèle (Accessors).
     */
    protected $appends = ['moyenne_score', 'performance_label', 'date_evaluee'];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * L'évaluation appartient à une visite.
     */
    public function visite(): BelongsTo
    {
        return $this->belongsTo(Visite::class, 'visite_id');
    }

    /**
     * L'évaluation est liée à un agent (modèle User).
     * Le withDefault() évite le "N/A" ou les erreurs sur les données orphelines.
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id')->withDefault([
            'name' => 'Agent non assigné'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (LOGIQUE MÉTIER)
    |--------------------------------------------------------------------------
    */

    /**
     * Calcule la moyenne des scores.
     * Utilisation : $evaluation->moyenne_score
     */
    public function getMoyenneScoreAttribute(): float
    {
        $scores = array_filter([
            $this->accueil, 
            $this->rapidite, 
            $this->satisfaction_globale
        ]);
        
        if (empty($scores)) return 0.0;
        
        return round(array_sum($scores) / count($scores), 1);
    }

    /**
     * Retourne un label textuel basé sur la moyenne.
     * Utilisation : $evaluation->performance_label
     */
    public function getPerformanceLabelAttribute(): string
    {
        $moyenne = $this->moyenne_score;

        return match (true) {
            $moyenne >= 4.5 => 'Excellent',
            $moyenne >= 3.5 => 'Satisfaisant',
            $moyenne >= 2.5 => 'Moyen',
            default         => 'Insuffisant',
        };
    }

    /**
     * Retourne la couleur CSS associée à la performance.
     */
    public function getPerformanceBadgeColorAttribute(): string
    {
        $moyenne = $this->moyenne_score;

        return match (true) {
            $moyenne >= 4.5 => 'success',
            $moyenne >= 3.5 => 'info',
            $moyenne >= 2.5 => 'warning',
            default         => 'danger',
        };
    }

    /**
     * Date formatée pour l'affichage humain.
     * Utilisation : $evaluation->date_evaluee
     */
    public function getDateEvalueeAttribute(): string
    {
        return $this->created_at ? $this->created_at->translatedFormat('d F Y à H:i') : 'Date inconnue';
    }
}