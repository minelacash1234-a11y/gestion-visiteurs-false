<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Visite extends Model
{
    use HasFactory;

    // 1. Constantes de statut
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_TERMINE  = 'termine'; 
    const STATUT_ANNULE   = 'annule';

    protected $table = 'visites';

    protected $fillable = [
        'code_visite', 
        'visiteur_id', 
        'user_id',
        'salle_id', 
        'agent_id',
        'service_visite',
        'agent_visite', 
        'motif', 
        'badge_id',
        'numero_badge',
        'heure_entree', 
        'heure_sortie', 
        'badge_restitue_at',
        'statut', 
        'rendez_vous_id',
    ];

    protected $casts = [
        'heure_entree'      => 'datetime',
        'heure_sortie'      => 'datetime',
        'badge_restitue_at' => 'datetime',
        'rendez_vous_id'    => 'integer',
        'agent_id'          => 'integer',
        'salle_id'          => 'integer',
        'visiteur_id'       => 'integer',
        'user_id'           => 'integer',
    ];

    /**
     * Boot logic : Automatisation et Sécurité
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($visite) {
            // Génération du Code métier unique
            if (empty($visite->code_visite)) {
                $visite->code_visite = self::genererCodeUnique();
            }
            
            // Attribution automatique du réceptionniste
            if (empty($visite->user_id) && auth()->check()) {
                $visite->user_id = auth()->id();
            }

            // Heure d'entrée par défaut
            $visite->heure_entree = $visite->heure_entree ?? now();

            // Résolution automatique Agent et Salle
            if ($visite->agent_id) {
                $agent = \App\Models\Agent::find($visite->agent_id);
                if ($agent) {
                    $visite->agent_visite = $visite->agent_visite ?? $agent->nom_complet;
                    $visite->service_visite = $visite->service_visite ?? ($agent->service->nom ?? $agent->fonction);
                    
                    if (empty($visite->salle_id)) {
                        $visite->salle_id = $agent->salle_id;
                    }
                }
            }

            // Normalisation des textes en Majuscules
            $visite->service_visite = Str::upper(trim($visite->service_visite ?? 'DIRECTION'));
            $visite->agent_visite   = Str::upper(trim($visite->agent_visite ?? 'INCONNU'));
            $visite->motif           = Str::upper(trim($visite->motif ?? 'VISITE'));
        });
    }

    public static function genererCodeUnique()
    {
        do {
            $code = 'VIS-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        } while (self::where('code_visite', $code)->exists());
        
        return $code;
    }

    /* -------------------------------------------------------------------------- */
    /* RELATIONS                                 */
    /* -------------------------------------------------------------------------- */

    public function accompagnants(): HasMany
    {
        return $this->hasMany(Accompagnant::class, 'visite_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id')->withDefault([
            'nom_complet' => $this->agent_visite ?? 'AGENT INCONNU',
        ]);
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id')->withDefault([
            'nom' => 'N/A',
            'etage' => '0'
        ]);
    }

    public function visiteur(): BelongsTo
    {
        return $this->belongsTo(Visiteur::class, 'visiteur_id');
    }

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function badge(): BelongsTo 
    {
        return $this->belongsTo(Badge::class, 'badge_id');
    }

    /* -------------------------------------------------------------------------- */
    /* ACCESSEURS                                 */
    /* -------------------------------------------------------------------------- */

    /**
     * Retourne la durée exacte HH:MM:SS
     * Idéal pour les calculs ou affichages stricts
     */
    protected function dureeHms(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->heure_entree) return '00:00:00';
                
                $debut = $this->heure_entree;
                $fin = ($this->statut === self::STATUT_TERMINE && $this->heure_sortie) 
                       ? $this->heure_sortie 
                       : now();
                
                $diff = $debut->diff($fin);

                return sprintf('%02d:%02d:%02d', 
                    ($diff->days * 24) + $diff->h, 
                    $diff->i, 
                    $diff->s
                );
            }
        );
    }

    /**
     * Version textuelle (ex: 1h 20m 05s) - Correspond à votre demande visuelle
     */
    protected function dureeFormatee(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->heure_entree) return '0s';
                
                $debut = $this->heure_entree;
                $fin = ($this->statut === self::STATUT_TERMINE && $this->heure_sortie) 
                       ? $this->heure_sortie 
                       : now();
                
                $diff = $debut->diff($fin);

                $parts = [];
                if ($diff->h > 0) $parts[] = $diff->h . 'h';
                if ($diff->i > 0 || $diff->h > 0) $parts[] = $diff->i . 'm';
                $parts[] = $diff->s . 's';

                return implode(' ', $parts);
            }
        );
    }

    /**
     * Badge de statut HTML
     */
    protected function statusBadge(): Attribute
    {
        return Attribute::make(
            get: function () {
                $config = [
                    self::STATUT_EN_COURS => ['class' => 'bg-warning text-dark', 'label' => 'En cours'],
                    self::STATUT_TERMINE  => ['class' => 'bg-success text-white', 'label' => 'Terminée'],
                    self::STATUT_ANNULE   => ['class' => 'bg-danger text-white', 'label' => 'Annulée'],
                ];
                
                $current = $config[$this->statut] ?? ['class' => 'bg-secondary text-white', 'label' => $this->statut];

                return sprintf(
                    '<span class="badge %s px-3 rounded-pill shadow-sm text-uppercase" style="font-size: 0.7rem; font-weight: 700;">%s</span>',
                    $current['class'],
                    $current['label']
                );
            }
        );
    }
}