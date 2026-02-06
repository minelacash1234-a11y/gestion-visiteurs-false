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

    // 1. Statuts harmonisés (Valeurs exactes en base de données)
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_TERMINE  = 'terminee'; 
    const STATUT_ANNULEE  = 'annulee';

    protected $table = 'visites';

    protected $fillable = [
        'code_visite', 
        'visiteur_id', 
        'user_id',
        'salle_id', 
        'service_visite',
        'agent_visite', 
        'agent_id',     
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
            // 1. Génération du Code unique
            $visite->code_visite = $visite->code_visite ?? self::genererCodeUnique();
            
            // 2. Attribution auto du réceptionniste
            if (auth()->check()) {
                $visite->user_id = $visite->user_id ?? auth()->id();
            }

            // 3. Statut et Heure par défaut
            $visite->statut = $visite->statut ?? self::STATUT_EN_COURS;
            $visite->heure_entree = $visite->heure_entree ?? now();

            // 4. RÉSOLUTION AUTO (AGENT & SALLE)
            if ($visite->agent_id) {
                // Utilisation du namespace complet pour éviter les erreurs de boot
                $agent = \App\Models\Agent::find($visite->agent_id);
                if ($agent) {
                    // Backup textuel pour l'historique (au cas où l'agent est supprimé un jour)
                    $visite->agent_visite = $visite->agent_visite ?? $agent->nom_complet;
                    $visite->service_visite = $visite->service_visite ?? ($agent->fonction ?? $agent->service);
                    
                    // Si aucune salle n'est forcée, on prend celle de l'agent
                    if (empty($visite->salle_id)) {
                        $visite->salle_id = $agent->salle_id;
                    }
                }
            }

            // 5. Normalisation des textes
            $visite->service_visite = $visite->service_visite ? Str::upper(trim($visite->service_visite)) : 'SECRETARIAT';
            $visite->agent_visite   = $visite->agent_visite ? Str::upper(trim($visite->agent_visite)) : 'INCONNU';
            $visite->motif          = $visite->motif ? Str::upper(trim($visite->motif)) : 'VISITE PROFESSIONNELLE';
        });
    }

    /**
     * Générateur de code métier
     */
    public static function genererCodeUnique()
    {
        do {
            $code = 'VIS-' . date('Y') . '-' . strtoupper(Str::random(6));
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
            'nom_complet' => $this->agent_visite ?? 'AGENT SUPPRIMÉ',
            'fonction'    => $this->service_visite ?? 'N/A'
        ]);
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id')->withDefault([
            'nom' => 'BUREAU NON SPÉCIFIÉ',
            'etage' => 'RDC'
        ]);
    }

    public function visiteur(): BelongsTo
    {
        return $this->belongsTo(Visiteur::class, 'visiteur_id')->withDefault([
            'nom' => 'VISITEUR',
            'prenom' => 'ANONYME'
        ]);
    }

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Système'
        ]);
    }

    public function badge(): BelongsTo 
    {
        return $this->belongsTo(Badge::class, 'badge_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (Calculs et Affichage)
    |--------------------------------------------------------------------------
    */

    /**
     * Calcule le temps passé dans les locaux
     */
    protected function dureeFormatee(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->heure_entree) return '--';
                
                $debut = $this->heure_entree;
                $fin = $this->heure_sortie ?? now();
                
                // On s'assure que ce sont des objets Carbon
                $debut = is_string($debut) ? Carbon::parse($debut) : $debut;
                $fin = is_string($fin) ? Carbon::parse($fin) : $fin;
                
                $diff = $debut->diff($fin);

                if ($diff->h > 0) return "{$diff->h}h {$diff->i}m";
                return "{$diff->i}m";
            }
        );
    }

    /**
     * Retourne le badge HTML du statut
     */
    protected function statusBadge(): Attribute
    {
        return Attribute::make(
            get: function () {
                $config = [
                    self::STATUT_EN_COURS => ['class' => 'bg-warning text-dark', 'label' => 'En cours'],
                    self::STATUT_TERMINE  => ['class' => 'bg-success', 'label' => 'Terminée'],
                    self::STATUT_ANNULEE  => ['class' => 'bg-danger', 'label' => 'Annulée'],
                ];
                
                $current = $config[$this->statut] ?? ['class' => 'bg-secondary', 'label' => $this->statut];

                return sprintf(
                    '<span class="badge %s px-3 rounded-pill shadow-sm">%s</span>',
                    $current['class'],
                    $current['label']
                );
            }
        );
    }
}