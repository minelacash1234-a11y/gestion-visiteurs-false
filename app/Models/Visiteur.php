<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Visiteur extends Model
{
    use HasFactory;

    /**
     * 1. Les attributs qui peuvent être assignés en masse.
     * Ajout de 'organisation' pour correspondre à votre vue index.
     */
    protected $fillable = [
        'nom', 
        'prenom', 
        'sexe', 
        'type_piece', 
        'numero_piece', 
        'telephone', 
        'email', 
        'entreprise', 
        'organisation', // Ajouté pour la cohérence avec la vue
        'fonction', 
        'photo', 
        'signature', 
        'statut', 
        'type', 
    ];

    /**
     * 2. Valeurs par défaut pour les attributs.
     */
    protected $attributes = [
        'statut' => 'actif',
    ];

    /**
     * 3. Constantes pour éviter les erreurs de frappe (Best Practice)
     */
    const STATUT_ACTIF = 'actif';
    const STATUT_BLOQUE = 'bloque';

    // --- RELATIONS ---

    /**
     * Un visiteur peut avoir plusieurs rendez-vous.
     */
    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class, 'visiteur_id');
    }

    /**
     * Un visiteur peut avoir plusieurs visites (Journal).
     */
    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class, 'visiteur_id');
    }

    /**
     * AJOUT : Historique des actions de sécurité.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(VisiteurLog::class, 'visiteur_id');
    }

    // --- ACCESSEURS (Formatting) ---

    /**
     * Accesseur pour le nom complet (Usage: $visiteur->nom_complet)
     */
    protected function nomComplet(): Attribute
    {
        return Attribute::make(
            get: fn () => strtoupper($this->nom ?? '') . ' ' . ucfirst($this->prenom ?? ''),
        );
    }

    /**
     * Accesseur intelligent pour le statut.
     */
    protected function statutLibelle(): Attribute
    {
        return Attribute::make(
            get: function () {
                $statut = strtolower($this->statut);
                if ($statut === 'actif') return 'Actif';
                if (in_array($statut, ['bloque', 'bloqué', 'ban'])) return 'Bloqué';
                return ucfirst($this->statut);
            }
        );
    }

    /**
     * AJOUT : Accesseur pour le chemin de la photo.
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->photo 
                ? asset('storage/' . $this->photo) 
                : asset('images/default-avatar.png'),
        );
    }

    // --- SCOPES ---

    /**
     * Scope pour filtrer UNIQUEMENT les visiteurs autorisés.
     */
    public function scopeActif($query)
    {
        return $query->where('statut', 'actif');
    }

    /**
     * Scope pour la recherche globale.
     */
    public function scopeRechercher($query, $term)
    {
        if (!$term) return $query;

        return $query->where(function($q) use ($term) {
            $q->where('nom', 'like', "%{$term}%")
              ->orWhere('prenom', 'like', "%{$term}%")
              ->orWhere('numero_piece', 'like', "%{$term}%")
              ->orWhere('telephone', 'like', "%{$term}%")
              ->orWhere('entreprise', 'like', "%{$term}%"); // Ajout de l'entreprise dans la recherche
        });
    }
}