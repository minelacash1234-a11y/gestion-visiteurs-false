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

    // 1. Constantes de statut pour éviter les erreurs de frappe
    const STATUT_EN_COURS = 'en_cours';
    const STATUT_TERMINEE = 'terminee';
    const STATUT_ANNULEE  = 'annulee';

    protected $table = 'visites';

    protected $fillable = [
        'code_visite', 
        'visiteur_id', 
        'user_id',
        'salle_id', 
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
    ];

    /**
     * Boot logic pour automatiser les données à la création
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($visite) {
            // Génération du code unique
            $visite->code_visite = $visite->code_visite ?? self::genererCodeUnique();
            
            // Attribution de l'utilisateur connecté
            if (auth()->check()) {
                $visite->user_id = $visite->user_id ?? auth()->id();
            }

            // Valeurs par défaut
            $visite->statut = $visite->statut ?? self::STATUT_EN_COURS;
            $visite->heure_entree = $visite->heure_entree ?? now();

            // Normalisation des textes (Majuscules et nettoyage)
            $visite->service_visite = Str::upper(trim($visite->service_visite));
            $visite->agent_visite = Str::upper(trim($visite->agent_visite));
            $visite->motif = Str::upper(trim($visite->motif));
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

    // --- ACCESSORS ---

    /**
     * Calcule la durée formatée (ex: 16m 4s)
     * Utilise l'heure de sortie si elle existe, sinon l'heure actuelle.
     */
    protected function dureeFormatee(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->heure_entree) return '--';
                
                // Si la visite est terminée, on fige le temps avec heure_sortie
                $fin = $this->heure_sortie ?? now();
                $totalSeconds = $this->heure_entree->diffInSeconds($fin);

                $h = floor($totalSeconds / 3600);
                $m = floor(($totalSeconds % 3600) / 60);
                $s = $totalSeconds % 60;

                if ($h > 0) {
                    return "{$h}h {$m}m {$s}s";
                }
                
                return "{$m}m {$s}s";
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
                    self::STATUT_EN_COURS => ['class' => 'bg-info',    'label' => 'En cours'],
                    self::STATUT_TERMINEE => ['class' => 'bg-success', 'label' => 'Terminée'],
                    self::STATUT_ANNULEE  => ['class' => 'bg-danger',  'label' => 'Annulée'],
                ];

                $current = $config[$this->statut] ?? ['class' => 'bg-secondary', 'label' => 'Inconnu'];

                return sprintf(
                    '<span class="badge %s shadow-sm px-3 rounded-pill">%s</span>',
                    $current['class'],
                    $current['label']
                );
            }
        );
    }

    // --- RELATIONS ---

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class)->withDefault(['nom' => 'N/A']);
    }

    public function visiteur(): BelongsTo
    {
        return $this->belongsTo(Visiteur::class)->withDefault([
            'nom' => 'Visiteur',
            'prenom' => 'Inconnu'
        ]);
    }

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class);
    }

    public function badge(): BelongsTo 
    {
        return $this->belongsTo(Badge::class);
    }

    public function rendezVous(): BelongsTo
    {
        return $this->belongsTo(RendezVous::class, 'rendez_vous_id');
    }
}