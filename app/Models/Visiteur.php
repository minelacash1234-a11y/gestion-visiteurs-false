<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Visiteur extends Model
{
    use HasFactory;

    /**
     * Constantes pour la gestion des accès (Audit & Sécurité).
     */
    const STATUT_ACTIF = 'actif';
    const STATUT_BLOQUE = 'bloque';

    /**
     * Attributs assignables en masse.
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
        'organisation', 
        'fonction', 
        'photo', 
        'signature', 
        'statut', 
        'type', 
    ];

    /**
     * Valeurs par défaut.
     */
    protected $attributes = [
        'statut' => self::STATUT_ACTIF,
    ];

    /**
     * Boot du modèle pour le Journal d'Audit FCPB.
     */
    protected static function booted()
    {
        // 1. JOURNAL D'AUDIT : NOUVEAU VISITEUR
        static::created(function ($visiteur) {
            self::logAction('VISITEUR_CRÉÉ', "Enregistrement de {$visiteur->nom} {$visiteur->prenom} (Pièce: {$visiteur->numero_piece})");
        });

        // 2. JOURNAL D'AUDIT : MISE À JOUR OU BLACKLIST
        static::updated(function ($visiteur) {
            if ($visiteur->isDirty('statut') && $visiteur->statut === self::STATUT_BLOQUE) {
                self::logAction('VISITEUR_BLOQUÉ', "Le visiteur {$visiteur->nom} a été mis sur liste noire.");
            }
        });
    }

    /**
     * Enregistrement dans la table audit_logs (Standard FCPB).
     */
    protected static function logAction($action, $details)
    {
        DB::table('audit_logs')->insert([
            'user_id'    => Auth::id(),
            'action'     => $action,
            'details'    => $details,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class, 'visiteur_id');
    }

    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class, 'visiteur_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(VisiteurLog::class, 'visiteur_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (Formatting)
    |--------------------------------------------------------------------------
    */

    /**
     * Retourne le nom complet formaté (NOM Prénom).
     */
    protected function nomComplet(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::upper($this->nom ?? '') . ' ' . Str::title($this->prenom ?? ''),
        );
    }

    /**
     * Libellé du statut pour l'affichage Blade.
     */
    protected function statutLibelle(): Attribute
    {
        return Attribute::make(
            get: function () {
                $statut = strtolower($this->statut);
                return match($statut) {
                    'actif'  => 'Actif',
                    'bloque', 'bloqué', 'ban' => 'Bloqué',
                    default  => ucfirst($this->statut),
                };
            }
        );
    }

    /**
     * URL de la photo avec image par défaut.
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->photo 
                ? asset('storage/' . $this->photo) 
                : asset('images/default-avatar.png'),
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES (Filtrage)
    |--------------------------------------------------------------------------
    */

    public function scopeActif($query)
    {
        return $query->where('statut', self::STATUT_ACTIF);
    }

    public function scopeRechercher($query, $term)
    {
        if (!$term) return $query;

        return $query->where(function($q) use ($term) {
            $q->where('nom', 'like', "%{$term}%")
              ->orWhere('prenom', 'like', "%{$term}%")
              ->orWhere('numero_piece', 'like', "%{$term}%")
              ->orWhere('telephone', 'like', "%{$term}%")
              ->orWhere('entreprise', 'like', "%{$term}%")
              ->orWhere('organisation', 'like', "%{$term}%");
        });
    }
}