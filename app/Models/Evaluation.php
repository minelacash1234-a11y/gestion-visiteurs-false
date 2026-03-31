<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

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
     * Attributs virtuels ajoutés automatiquement lors de la conversion en JSON/Array.
     */
    protected $appends = [
        'moyenne_score', 
        'performance_label', 
        'performance_badge_color', 
        'date_evaluee'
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
        return $this->belongsTo(Visite::class, 'visite_id');
    }

    /**
     * L'évaluation est liée à l'agent (User).
     * withDefault assure que l'affichage ne plante pas si l'user est supprimé.
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id')->withDefault([
            'name' => 'Agent inconnu',
            'nom_complet' => 'Agent inconnu'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (LOGIQUE MÉTIER FCPB)
    |--------------------------------------------------------------------------
    */

    /**
     * Calcule la moyenne des scores.
     */
    public function getMoyenneScoreAttribute(): float
    {
        $scores = [
            (int) ($this->accueil ?? 0), 
            (int) ($this->rapidite ?? 0), 
            (int) ($this->satisfaction_globale ?? 0)
        ];
        
        $filtered = array_filter($scores, fn($val) => $val > 0);
        
        if (count($filtered) === 0) return 0.0;
        
        return round(array_sum($filtered) / count($filtered), 1);
    }

    /**
     * Retourne un label textuel basé sur la moyenne.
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
     * Retourne la couleur associée (Identité visuelle FCPB).
     */
    public function getPerformanceBadgeColorAttribute(): string
    {
        $moyenne = $this->moyenne_score;

        return match (true) {
            $moyenne >= 3.5 => '#2d8a42', // Vert FCPB
            $moyenne >= 2.5 => '#ffc107', // Warning (Jaune)
            default         => '#dc3545', // Danger (Rouge)
        };
    }

    /**
     * Date formatée en français.
     */
    public function getDateEvalueeAttribute(): string
    {
        if (!$this->created_at) return 'Date inconnue';
        
        // On force la localisation en français pour Carbon
        return ucfirst($this->created_at->locale('fr')->translatedFormat('d F Y à H:i'));
    }
}