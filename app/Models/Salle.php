<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;

    protected $table = 'salles';

    /**
     * 1. Les attributs assignables en masse.
     */
    protected $fillable = [
        'nom',
        'etage',
        'capacite',
        'places_occupees',
        'statut',
    ];

    /**
     * 2. Valeurs par défaut.
     */
    protected $attributes = [
        'statut' => 'Libre', 
        'capacite' => 1,
        'places_occupees' => 0,
    ];

    protected $casts = [
        'capacite' => 'integer',
        'places_occupees' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | LOGIQUE AUTOMATIQUE
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        // Met à jour le statut automatiquement avant chaque sauvegarde
        static::saving(function ($salle) {
            if ($salle->statut !== 'Maintenance') {
                if ($salle->places_occupees >= $salle->capacite) {
                    $salle->statut = 'Occupée';
                } elseif ($salle->places_occupees > 0) {
                    $salle->statut = 'Partielle';
                } else {
                    $salle->statut = 'Libre';
                }
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS (Crucial pour vos nouvelles colonnes)
    |--------------------------------------------------------------------------
    */

    /**
     * Relation vers les agents affectés à ce bureau
     */
    public function agents()
    {
        return $this->hasMany(Agent::class, 'salle_id');
    }

    /**
     * Relation vers les visites en cours dans cette salle
     */
    public function visites()
    {
        return $this->hasMany(Visite::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES & ACCESSEURS
    |--------------------------------------------------------------------------
    */

    /**
     * Scope pour récupérer les salles prêtes à recevoir des visiteurs
     */
    public function scopeDisponibles($query)
    {
        return $query->where('statut', '!=', 'Maintenance')
                     ->whereColumn('places_occupees', '<', 'capacite');
    }

    /**
     * Calcul des places restantes
     */
    public function getPlacesRestantesAttribute()
    {
        return max(0, $this->capacite - $this->places_occupees);
    }

    /**
     * Vérifie si le nombre d'agents dépasse la capacité du bureau
     */
    public function getEstEnSurchargeAttribute()
    {
        // On utilise loadCount si ce n'est pas déjà fait pour la performance
        $count = $this->agents_count ?? $this->agents()->count();
        return $count > $this->capacite;
    }
}