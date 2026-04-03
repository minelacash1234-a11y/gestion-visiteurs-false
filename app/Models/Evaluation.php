<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
     * Attributs virtuels ajoutés lors de la conversion.
     */
    protected $appends = [
        'moyenne_score', 
        'performance_label', 
        'performance_badge_color', 
        'date_evaluee'
    ];

    /**
     * Boot du modèle pour le Journal d'Audit FCPB.
     */
    protected static function booted()
    {
        // JOURNAL D'AUDIT : CRÉATION (Dépôt d'un avis)
        static::created(function ($evaluation) {
            $score = $evaluation->moyenne_score;
            self::logAction('ÉVALUATION_DÉPOSÉE', "Nouvel avis client reçu. Score moyen : {$score}/5");
        });

        // JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($evaluation) {
            self::logAction('ÉVALUATION_SUPPRIMÉE', "Avis supprimé pour la visite ID : {$evaluation->visite_id}");
        });
    }

    /**
     * Enregistrement dans la table audit_logs.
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
        // Relation liée à User ou Agent selon votre structure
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
     * Label textuel de performance.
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
     * Couleur du badge (Charte FCPB : Vert #2d8a42).
     */
    public function getPerformanceBadgeColorAttribute(): string
    {
        $moyenne = $this->moyenne_score;

        return match (true) {
            $moyenne >= 3.5 => '#2d8a42', // Vert FCPB
            $moyenne >= 2.5 => '#ffc107', // Jaune
            default         => '#dc3545', // Rouge
        };
    }

    /**
     * Date formatée en français.
     */
    public function getDateEvalueeAttribute(): string
    {
        if (!$this->created_at) return 'Date inconnue';
        return ucfirst($this->created_at->locale('fr')->translatedFormat('d F Y à H:i'));
    }
}