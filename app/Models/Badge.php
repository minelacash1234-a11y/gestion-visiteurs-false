<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Ajouté car présent dans votre table
use App\Models\Gestion\Visite;

class Badge extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * La table associée au modèle.
     */
    protected $table = 'badges';

    /**
     * Les attributs qui peuvent être assignés en masse.
     * Corrigé : Utilisation stricte de 'code_badge' selon votre DB.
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
     * Boot du modèle pour le formatage automatique.
     */
    protected static function booted()
    {
        static::saving(function ($badge) {
            if ($badge->code_badge) {
                // Nettoyage et mise en majuscules automatique (ex: b003 -> B003)
                $badge->code_badge = strtoupper(trim($badge->code_badge));
            }
        });
    }

    /**
     * RELATION : Un badge peut être lié à plusieurs visites.
     * Liaison : 'code_badge' (cette table) -> 'numero_badge' (table visites)
     */
    public function visites()
    {
        return $this->hasMany(Visite::class, 'numero_badge', 'code_badge');
    }

    /**
     * RELATION : Récupérer la visite actuellement active pour ce badge.
     * Utile pour savoir qui détient le badge en ce moment.
     */
    public function visiteActuelle()
    {
        return $this->hasOne(Visite::class, 'numero_badge', 'code_badge')
                    ->where('statut', 'en_cours')
                    ->latest(); // Prend la plus récente si plusieurs existent par erreur
    }

    /**
     * SCOPES : Pour filtrer facilement dans vos contrôleurs
     * Usage : Badge::disponible()->get();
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
     * ACCESSEURS : Propriétés calculées
     */
    
    // Vérifier si le badge est libre ($badge->est_disponible)
    public function getEstDisponibleAttribute()
    {
        return $this->statut === 'disponible';
    }

    // Formater l'affichage du type avec une majuscule ($badge->type_formate)
    public function getTypeFormateAttribute()
    {
        return ucfirst($this->type);
    }
}