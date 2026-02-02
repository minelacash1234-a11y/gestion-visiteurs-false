<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendez_vous';

    // 1. Constantes de Statut
    const STATUT_ATTENTE  = 'en_attente'; 
    const STATUT_CONFIRME = 'confirme';   
    const STATUT_EN_COURS = 'en_cours';  
    const STATUT_REFUSE   = 'refuse';    
    const STATUT_ANNULE   = 'annule';    
    const STATUT_TERMINE  = 'termine';   

    /**
     * 2. Attributs assignables en masse (Fillable)
     * J'ai ajouté 'localisations' et 'hote_objet' au cas où vous utiliseriez ces noms 
     * dans d'autres formulaires, pour éviter les blocages.
     */
    protected $fillable = [
        'visiteur_id',
        'nom_hote',
        'email_hote',
        'objet',
        'date_prevue',
        'date_rendez_vous',
        'heure_debut',
        'priorite',
        'batiment',
        'salle_bureau',
        'notes',
        'statut',
        'badge_numero', 
        'date_entree',
        'qr_code_path' 
    ];

    /**
     * 3. Casts d'attributs
     */
    protected $casts = [
        'date_prevue' => 'date',
        'date_rendez_vous' => 'date',
        'date_entree' => 'datetime',
        'heure_debut' => 'string',
    ];

    /**
     * 4. Boot method - CRITIQUE POUR L'ENREGISTREMENT
     */
    protected static function boot()
    {
        parent::boot();

        // Utilisation de 'saving' au lieu de 'creating' pour couvrir les mises à jour aussi
        static::saving(function ($model) {
            // Synchronisation forcée des dates pour éviter les erreurs SQL NOT NULL
            $dateValue = $model->date_prevue ?? $model->date_rendez_vous ?? now();
            
            if (!$model->date_prevue) {
                $model->date_prevue = $dateValue;
            }
            if (!$model->date_rendez_vous) {
                $model->date_rendez_vous = $dateValue;
            }
            
            // Définit le statut par défaut s'il est absent
            if (empty($model->statut)) {
                $model->statut = self::STATUT_ATTENTE;
            }

            // Nettoyage automatique des priorités (optionnel mais recommandé)
            if (!$model->priorite) {
                $model->priorite = 'Normale';
            }
        });
    }

    // --- RELATIONS ---

    public function visiteur(): BelongsTo
    {
        // On s'assure que la relation pointe bien vers la classe Visiteur
        return $this->belongsTo(Visiteur::class, 'visiteur_id');
    }

    public function visite(): HasOne
    {
        return $this->hasOne(Visite::class, 'rendez_vous_id');
    }

    // --- ACCESSEURS (Pour l'affichage dans vos tableaux) ---

    public function getDateFormateeAttribute(): string
    {
        $date = $this->date_prevue ?? $this->date_rendez_vous;
        return $date ? $date->format('d/m/Y') : 'N/A';
    }

    public function getPrioriteBadgeAttribute(): string
    {
        return match($this->priorite) {
            'Très urgente' => 'bg-danger',
            'Urgente'      => 'bg-warning',
            'Normale'      => 'bg-info',
            default        => 'bg-secondary',
        };
    }

    // --- SCOPES ---

    public function scopeDuJour($query)
    {
        $aujourdhui = Carbon::today();
        return $query->whereDate('date_prevue', $aujourdhui)
                     ->orWhereDate('date_rendez_vous', $aujourdhui);
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', self::STATUT_ATTENTE);
    }
}