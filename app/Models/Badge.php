<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Gestion\Visite;

class Badge extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'code',
        'type',
        'statut',
        'description', // Ajouté pour correspondre à la migration
    ];

    /**
     * Valeurs par défaut pour les attributs du modèle.
     */
    protected $attributes = [
        'statut' => 'disponible',
        'type' => 'visiteur',
    ];

    /**
     * Boot du modèle pour formater automatiquement le code.
     */
    protected static function booted()
    {
        // Formater en majuscules à la création ET à la mise à jour
        static::saving(function ($badge) {
            $badge->code = strtoupper(trim($badge->code));
        });
    }

    /**
     * RELATION : Un badge est lié à plusieurs visites.
     * Note : On utilise 'numero_badge' comme clé étrangère si c'est le code qui est stocké.
     */
    public function visites()
    {
        return $this->hasMany(Visite::class, 'numero_badge', 'code');
    }

    /**
     * RELATION : Récupérer la visite actuellement en cours pour ce badge.
     */
    public function visiteActuelle()
    {
        return $this->hasOne(Visite::class, 'numero_badge', 'code')
                    ->where('statut', 'en_cours');
    }

    /**
     * SCOPES : Filtres simplifiés
     */
    public function scopeDisponible($query)
    {
        return $query->where('statut', 'disponible');
    }

    public function scopeOccupe($query)
    {
        return $query->where('statut', 'occupe');
    }

    /**
     * ACCESSEUR : Vérifier rapidement la disponibilité
     */
    public function getEstDisponibleAttribute()
    {
        return $this->statut === 'disponible';
    }
}