<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont assignables en masse.
     * Note : 'salle_id' est crucial pour l'attribution automatique du bureau [cite: 2026-02-18].
     */
    protected $fillable = [
        'direction_id', 
        'salle_id', 
        'nom', 
        'chef_service_nom', 
        'chef_service_email', // Utilisé pour rendez_vous_notification.blade.php [cite: 2026-02-09]
        'chef_service_telephone', 
        'bureau_nom', 
        'etage'
    ];

    /**
     * Relation : Un Service appartient à une Direction.
     */
    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class);
    }

    /**
     * Relation : Un Service est localisé dans une Salle (Bureau).
     * Cette méthode permet de récupérer dynamiquement le nom du bureau (ex: Yonli Alida) [cite: 2026-02-18].
     */
    public function salle(): BelongsTo
    {
        // On précise 'salle_id' comme clé étrangère pour éviter tout conflit
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    /**
     * Accesseur pour le nom complet de la localisation.
     * Utile pour afficher "Yonli Alida (RDC)" directement dans la vue.
     */
    public function getLocalisationCompleteAttribute(): string
    {
        if ($this->salle) {
            $etage = $this->salle->etage == 0 ? 'RDC' : $this->salle->etage . 'e étage';
            return "{$this->salle->nom} ({$etage})";
        }
        return 'Non défini';
    }

    /**
     * Accesseur pour faciliter la récupération du responsable.
     */
    public function getResponsableAttribute()
    {
        return $this->chef_service_nom ?? 'Non défini';
    }
}