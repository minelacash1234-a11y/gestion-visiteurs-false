<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'visite_id',
        'agent_id', // Vérifiez bien que c'est le nom de la colonne en DB
        'accueil',
        'rapidite',
        'satisfaction_globale',
        'commentaire',
    ];

    protected $casts = [
        'accueil'              => 'integer',
        'rapidite'             => 'integer',
        'satisfaction_globale' => 'integer',
        'created_at'           => 'datetime',
    ];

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
        return $this->belongsTo(Visite::class);
    }

    /**
     * CORRECTION CRITIQUE : 
     * Si vos agents sont des utilisateurs, la relation doit pointer vers User.
     * Si vous avez réellement un modèle Agent, gardez Agent::class.
     */
    public function agent(): BelongsTo
    {
        // On pointe vers User car le contrôleur utilise User::orderBy('name')->get()
        return $this->belongsTo(User::class, 'agent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (LOGIQUE MÉTIER)
    |--------------------------------------------------------------------------
    */

    /**
     * Calcule la moyenne.
     * $evaluation->moyenne_score
     */
    public function getMoyenneScoreAttribute(): float
    {
        $scores = array_filter([$this->accueil, $this->rapidite, $this->satisfaction_globale]);
        if (empty($scores)) return 0.0;
        
        return round(array_sum($scores) / count($scores), 1);
    }

    /**
     * Label de performance.
     * $evaluation->performance_label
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
     * Date formatée.
     * $evaluation->date_evaluee
     */
    public function getDateEvalueeAttribute(): string
    {
        return $this->created_at ? $this->created_at->format('d/m/Y à H:i') : 'Date inconnue';
    }
}