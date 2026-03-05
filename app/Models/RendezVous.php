<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Agent; // Ajouté pour éviter l'erreur "Class Agent not found" dans le boot
use App\Models\Visiteur;
use App\Models\Badge;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendez_vous';

    // 1. Constantes de Statut
    const STATUT_ATTENTE     = 'en_attente'; 
    const STATUT_CONFIRME    = 'confirme';   
    const STATUT_EN_COURS    = 'en_cours';  
    const STATUT_REFUSE      = 'refuse';    
    const STATUT_ANNULE      = 'annule';    
    const STATUT_TERMINE     = 'termine';   
    const STATUT_REPROGRAMME = 'reprogramme';

    /**
     * 2. Attributs assignables en masse
     */
    protected $fillable = [
        'visiteur_id',
        'agent_id',       
        'nom_hote',
        'email_hote',
        'objet',
        'notes',
        'type_rdv',
        'date_rdv', // Assurez-vous que votre base utilise bien 'date_rdv'
        'heure_debut',
        'heure_fin',
        'priorite',
        'statut',
        'reponse_agent',
        'motif_statut',
        'site',
        'batiment',
        'etage',
        'salle_bureau',
        'lieu',
        'date_entree',
        'date_sortie',
        'badge_id',           
        'badge_numero',       
        'qr_code_token',
        'qr_code_path',
        'created_by'
    ];

    /**
     * 3. Casts d'attributs
     */
    protected $casts = [
        'date_rdv'    => 'date',
        'date_entree' => 'datetime',
        'date_sortie' => 'datetime',
    ];

    /**
     * 4. Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Génération du Token QR Code unique
            if (empty($model->qr_code_token)) {
                $model->qr_code_token = (string) Str::uuid();
            }

            // Utilisateur créateur
            if (auth()->check() && empty($model->created_by)) {
                $model->created_by = auth()->id();
            }
        });

        static::saving(function ($model) {
            // Remplissage automatique de l'Hôte via l'Agent
            if ($model->agent_id && (empty($model->nom_hote) || empty($model->email_hote))) {
                // Utilisation de la relation agent() pour éviter les erreurs de chargement
                $agent = $model->agent ?: Agent::find($model->agent_id);
                if ($agent) {
                    $model->nom_hote = $model->nom_hote ?: ($agent->nom_complet ?? $agent->nom);
                    $model->email_hote = $model->email_hote ?: $agent->email;
                }
            }

            // --- CORRECTION ET SYNCHRONISATION DES MOTIFS ---
            $motif = $model->reponse_agent ?: $model->motif_statut;
            
            if ($motif) {
                $motifMaj = strtoupper($motif);
                $model->reponse_agent = $motifMaj;
                $model->motif_statut = $motifMaj;
            }

            // Valeurs par défaut
            $model->statut = $model->statut ?? self::STATUT_ATTENTE;
            $model->priorite = $model->priorite ?? 'Normale';
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function visiteur(): BelongsTo
    {
        return $this->belongsTo(Visiteur::class, 'visiteur_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class, 'badge_id');
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */

    public function getLocalisationCompleteAttribute(): string
    {
        return $this->lieu ?: ($this->batiment ?: 'Non spécifié');
    }

    public function getNumeroDuBadgeAttribute(): string
    {
        return $this->badge ? $this->badge->code_badge : ($this->badge_numero ?? 'N/A');
    }

    public function getNomCompletVisiteurAttribute(): string
    {
        if (!$this->visiteur) return "Visiteur Inconnu";
        return "{$this->visiteur->prenom} " . strtoupper($this->visiteur->nom);
    }

    public function getDateFormateeAttribute(): string
    {
        return $this->date_rdv ? $this->date_rdv->translatedFormat('d F Y') : 'N/A';
    }

    public function getStatutBadgeAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_ATTENTE     => 'badge bg-secondary',
            self::STATUT_CONFIRME    => 'badge bg-primary',
            self::STATUT_REPROGRAMME => 'badge bg-success', 
            self::STATUT_EN_COURS    => 'badge bg-warning text-dark',
            self::STATUT_TERMINE     => 'badge bg-secondary',
            self::STATUT_REFUSE, 
            self::STATUT_ANNULE      => 'badge bg-danger',
            default                  => 'badge bg-dark',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeDuJour(Builder $query): Builder
    {
        return $query->whereDate('date_rdv', Carbon::today());
    }

    public function scopeEnAttente(Builder $query): Builder
    {
        return $query->where('statut', self::STATUT_ATTENTE);
    }
}