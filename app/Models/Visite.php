<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Visite extends Model
{
    use HasFactory;

    // 1. Constantes de statut (Harmonisées avec la migration)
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
    ];

    /**
     * Boot logic : Automatisation et Sécurité des données
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($visite) {
            // 1. Génération du Code métier unique
            if (empty($visite->code_visite)) {
                $visite->code_visite = self::genererCodeUnique();
            }
            
            // 2. Attribution auto du réceptionniste
            if (empty($visite->user_id) && auth()->check()) {
                $visite->user_id = auth()->id();
            }

            // 3. Heure par défaut si non précisée
            $visite->heure_entree = $visite->heure_entree ?? now();

            // 4. RÉSOLUTION AUTO (AGENT & SALLE)
            if ($visite->agent_id) {
                // Utilisation du namespace complet pour éviter les erreurs de cycle de boot
                $agent = \App\Models\Agent::find($visite->agent_id);
                if ($agent) {
                    // Sauvegarde textuelle pour l'historique (Denormalisation)
                    $visite->agent_visite = $visite->agent_visite ?? $agent->nom_complet;
                    $visite->service_visite = $visite->service_visite ?? ($agent->fonction ?? $agent->service);
                    
                    // Si aucune salle n'est forcée, on prend celle de l'agent
                    if (empty($visite->salle_id)) {
                        $visite->salle_id = $agent->salle_id;
                    }
                }
            }

            // 5. Normalisation des textes (Majuscules pour la propreté)
            $visite->service_visite = Str::upper(trim($visite->service_visite ?? 'SECRETARIAT'));
            $visite->agent_visite   = Str::upper(trim($visite->agent_visite ?? 'INCONNU'));
            $visite->motif          = Str::upper(trim($visite->motif ?? 'VISITE PROFESSIONNELLE'));
        });
    }

    /**
     * Générateur de code métier robuste
     */
    public static function genererCodeUnique()
    {
        do {
            // Format : VIS-20260208-A1B2C
            $code = 'VIS-' . date('Ymd') . '-' . strtoupper(Str::random(5));
        } while (self::where('code_visite', $code)->exists());
        
        return $code;
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (Formatting pour la Vue)
    |--------------------------------------------------------------------------
    */

    /**
     * Calcule la durée de présence
     * Usage : $visite->duree_formatee
     */
    protected function dureeFormatee(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->heure_entree) return '--';
                
                $debut = $this->heure_entree;
                $fin = $this->heure_sortie ?? now();
                
                $diff = $debut->diff($fin);

                if ($diff->h > 0) return $diff->format('%hh %im');
                return $diff->format('%im');
            }
        );
    }

    /**
     * Retourne le badge HTML du statut
     * Usage : {!! $visite->status_badge !!}
     */
    protected function statusBadge(): Attribute
    {
        return Attribute::make(
            get: function () {
                $config = [
                    self::STATUT_EN_COURS => ['class' => 'bg-warning text-dark', 'label' => 'En cours'],
                    self::STATUT_TERMINE  => ['class' => 'bg-success', 'label' => 'Terminée'],
                    self::STATUT_ANNULE   => ['class' => 'bg-danger', 'label' => 'Annulée'],
                ];
                
                $current = $config[$this->statut] ?? ['class' => 'bg-secondary', 'label' => $this->statut];

                return sprintf(
                    '<span class="badge %s px-3 rounded-pill shadow-sm text-uppercase" style="font-size: 0.75rem;">%s</span>',
                    $current['class'],
                    $current['label']
                );
            }
        );
    }
}