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
     * Les attributs qui sont assignables en masse.
     */
    protected $fillable = [
        'direction_id', 
        'agent_id', // ID du responsable (Chef de Service)
        'nom', 
    ];

    /**
     * Relation : Un Service appartient à une Direction.
     */
    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    /**
     * Relation : Un Service est dirigé par un Agent (Chef de Service).
     * Utilisé pour les notifications dans rendez_vous_notification.blade.php
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    /**
     * Relation : Un service a plusieurs agents.
     * Utile si vous voulez lister tous les membres d'un service.
     */
    public function agents(): HasMany
    {
        return $this->hasMany(Agent::class);
    }

    /**
     * SOLUTION À L'ERREUR 500 : Relation via l'agent responsable.
     * Si votre code appelle Service::with('salle'), cette méthode évite le crash
     * en redirigeant vers la salle du responsable.
     */
    public function salle()
    {
        // On retourne la relation salle de l'agent responsable
        // Note: Cela suppose que la table 'agents' a une colonne 'salle_id'
        return $this->agent ? $this->agent->salle() : null;
    }

    /**
     * Accesseur : Responsable
     */
    public function getResponsableAttribute(): string
    {
        return $this->agent ? $this->agent->nom_complet : 'Non défini';
    }

    /**
     * Accesseur : Localisation (Salle + Étage)
     * Basé sur les contraintes de bureau et d'étage de l'agent responsable.
     */
    public function getLocalisationAttribute(): string
    {
        if ($this->agent && $this->agent->salle) {
            $salle = $this->agent->salle;
            $etage = ($salle->etage == 0 || strtolower($salle->etage) == 'rdc') ? 'RDC' : $salle->etage . 'e étage';
            return "{$salle->nom} ({$etage})";
        }
        
        return 'Bureau non défini';
    }
}