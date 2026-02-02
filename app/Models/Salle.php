<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;

    /**
     * La table associée au modèle.
     * (Optionnel si votre table s'appelle bien 'salles')
     */
    protected $table = 'salles';

    /**
     * Les attributs qui peuvent être assignés en masse.
     * Permet à Salle::create($data) de fonctionner.
     */
    protected $fillable = [
        'nom',
        'etage',
        'capacite',
        'statut',
    ];

    /**
     * Valeurs par défaut pour les attributs du modèle.
     */
    protected $attributes = [
        'statut' => 'disponible',
        'capacite' => 0,
    ];

    /**
     * Casts des attributs.
     * Garantit que la capacité est toujours un entier.
     */
    protected $casts = [
        'capacite' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * --- SCOPES (Optionnel mais recommandé) ---
     * Permet de faire Salle::disponible()->get()
     */
    public function scopeDisponible($query)
    {
        return $query->where('statut', 'disponible');
    }

    public function scopeOccupee($query)
    {
        return $query->where('statut', 'occupee');
    }
}