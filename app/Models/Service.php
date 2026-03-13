<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     * Respect de la charte FCPB (Vert et Blanc).
     */
    protected $fillable = [
        'direction_id', 
        'agent_id', // ID du responsable (Chef de Service)
        'nom', 
        'salle_id', // Ajouté ici car utilisé dans la méthode salle()
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Relation : Un Service appartient à une Direction.
     */
    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    /**
     * Relation : Le responsable du service (Chef de Service).
     * Lié à la table 'agents' suite à la correction de la clé étrangère.
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    /**
     * Relation : Tous les agents rattachés à ce service.
     */
    public function agents(): HasMany
    {
        return $this->hasMany(Agent::class, 'service_id');
    }

    /**
     * Relation : Salle associée directement au service (si elle existe en base).
     */
    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (LOGIQUE MÉTIER & CHARTE FCPB)
    |--------------------------------------------------------------------------
    */

    /**
     * Nom du responsable.
     * Sécurisé contre les valeurs nulles.
     */
    public function getResponsableAttribute(): string
    {
        return $this->agent ? $this->agent->nom_complet : 'Aucun responsable défini';
    }

    /**
     * Localisation dynamique.
     * Priorise la salle directe du service, sinon celle du responsable.
     */
    public function getLocalisationAttribute(): string
    {
        // 1. On cherche la salle directe du service, sinon celle du responsable
        $salle = $this->salle ?? ($this->agent ? $this->agent->salle : null);

        if ($salle) {
            $etage = $salle->etage;
            
            // Formatage de l'étage (RDC, 1er, 2e...)
            if ($etage === 0 || strtolower((string)$etage) === 'rdc') {
                $etageLabel = 'RDC';
            } else {
                $suffixe = ($etage == 1) ? 'er' : 'e';
                $etageLabel = "{$etage}{$suffixe} étage";
            }
                
            return "{$salle->nom} ({$etageLabel})";
        }
        
        return 'Localisation non définie';
    }

    /**
     * Statut des horaires pour les rendez-vous.
     * Basé sur vos contraintes : 12h30-13h30 et 16h00-08h00 exclus.
     */
    public function getEstOuvertAttribute(): bool
    {
        $now = now();
        $heure = $now->format('H:i');
        $jour = $now->dayOfWeek; // 0 (dimanche) à 6 (samedi)

        // Fermé Samedi (6) et Dimanche (0)
        if ($jour === 0 || $jour === 6) return false;

        // Fermé entre 12h30 et 13h30
        if ($heure >= '12:30' && $heure <= '13:30') return false;

        // Fermé entre 16h00 et 08h00
        if ($heure >= '16:00' || $heure < '08:00') return false;

        return true;
    }
}