<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Direction extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     * Respecte la charte graphique FCPB (Vert et Blanc).
     */
    protected $fillable = [
        'entite_id', 
        'nom', 
        'chef_direction_nom', 
        'chef_direction_email', 
        'chef_direction_telephone', 
        'bureau_nom', 
        'etage'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Une Direction appartient à une Entité (Si applicable dans votre structure).
     */
    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class, 'entite_id');
    }

    /**
     * Une Direction possède plusieurs Services.
     * Crucial pour le filtrage en cascade (Direction > Service > Agent).
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'direction_id');
    }

    /**
     * Relation directe vers les Agents rattachés aux services de cette direction.
     */
    public function agents()
    {
        return $this->hasManyThrough(Agent::class, Service::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (LOGIQUE MÉTIER)
    |--------------------------------------------------------------------------
    */

    /**
     * Accesseur pour la localisation formatée.
     * Gère le "RDC" et le formatage des étages selon les standards FCPB.
     */
    public function getLocalisationCompleteAttribute(): string
    {
        $bureau = $this->bureau_nom ?? 'Bureau non défini';
        
        if ($this->etage === null || $this->etage === '' || $this->etage == 0 || strtolower($this->etage) == 'rdc') {
            $etageLabel = 'RDC';
        } else {
            $etageLabel = $this->etage . ($this->etage == 1 ? 'er' : 'e') . ' étage';
        }

        return "{$bureau} ({$etageLabel})";
    }
}