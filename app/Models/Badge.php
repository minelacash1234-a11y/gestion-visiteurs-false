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
     * Corrigé : On utilise 'code_badge' pour correspondre à votre base de données.
     */
    protected $fillable = [
        'code_badge', 
        'type',
        'statut',
        'description',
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
        static::saving(function ($badge) {
            if ($badge->code_badge) {
                $badge->code_badge = strtoupper(trim($badge->code_badge));
            }
        });
    }

    /**
     * 1. RELATION : Un badge est lié à plusieurs visites.
     * On lie la colonne 'code_badge' de cette table à 'numero_badge' de la table visites.
     */
    public function visites()
    {
        return $this->hasMany(Visite::class, 'numero_badge', 'code_badge');
    }

    /**
     * 2. RELATION : Récupérer la visite actuellement en cours pour ce badge.
     */
    public function visiteActuelle()
    {
        return $this->hasOne(Visite::class, 'numero_badge', 'code_badge')
                    ->where('statut', 'en_cours');
    }

    /**
     * 3. SCOPES : Filtres simplifiés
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
     * 4. ACCESSEUR : Vérifier rapidement la disponibilité
     * Usage : $badge->est_disponible
     */
    public function getEstDisponibleAttribute()
    {
        return $this->statut === 'disponible';
    }
}