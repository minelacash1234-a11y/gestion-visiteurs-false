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
     * On suit la charte FCPB (Vert et Blanc).
     */
    protected $fillable = [
        'direction_id', 
        'agent_id', // ID du responsable (Chef de Service)
        'nom', 
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Relation : Un Service appartient à une Direction.
     * Crucial pour le filtre de recherche dans les rapports.
     */
    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    /**
     * Relation : Le responsable du service (Chef de Service).
     * Utilisé pour rendez_vous_notification.blade.php.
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
     * CORRECTION RELATION SALLE :
     * Pour éviter l'erreur 500 lors d'un Service::with('salle'), 
     * on définit une relation BelongsTo. Si la salle est liée au responsable, 
     * il est préférable d'y accéder via $service->agent->salle.
     */
    public function salle(): BelongsTo
    {
        // Si la table services n'a pas de salle_id, cette relation retournera null proprement sans crasher
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (LOGIQUE MÉTIER)
    |--------------------------------------------------------------------------
    */

    /**
     * Nom du responsable.
     */
    public function getResponsableAttribute(): string
    {
        return $this->agent ? $this->agent->nom_complet : 'Non défini';
    }

    /**
     * Localisation basée sur la salle de l'agent responsable.
     * Respecte la nomenclature RDC / Étages.
     */
    public function getLocalisationAttribute(): string
    {
        // On vérifie d'abord si l'agent existe, puis si sa salle existe
        if ($this->agent && $this->agent->salle) {
            $salle = $this->agent->salle;
            
            $etageLabel = ($salle->etage == 0 || strtolower($salle->etage) == 'rdc') 
                ? 'RDC' 
                : $salle->etage . ($salle->etage == 1 ? 'er' : 'e') . ' étage';
                
            return "{$salle->nom} ({$etageLabel})";
        }
        
        return 'Localisation non définie';
    }
}