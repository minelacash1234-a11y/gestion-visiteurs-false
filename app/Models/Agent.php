<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Agent extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'matricule',
        'nom_complet',
        'fonction',
        'telephone',
        'email',
        'photo',
        'role',
        'statut',
        'salle_id',
        'disponible',
        'user_id'
    ];

    /**
     * Casts automatiques.
     */
    protected $casts = [
        'disponible' => 'boolean',
        'salle_id'   => 'integer',
        'user_id'    => 'integer',
    ];

    /**
     * LOGIQUE D'AUTO-GÉNÉRATION DU MATRICULE
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($agent) {
            if (empty($agent->matricule)) {
                $annee = date('Y');
                // Récupère le dernier agent créé cette année pour incrémenter
                $dernierAgent = self::whereYear('created_at', $annee)->latest()->first();
                $nombre = $dernierAgent ? ((int) substr($dernierAgent->matricule, -4)) + 1 : 1;
                
                $agent->matricule = 'AG-' . $annee . '-' . str_pad($nombre, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    // Relation avec les Rendez-vous (Table rendez_vous)
    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class, 'agent_id');
    }

    // Relation avec les Visites (Si vous avez une table visites séparée)
    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class, 'agent_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES (Filtres réutilisables)
    |--------------------------------------------------------------------------
    */

    public function scopeActifs($query)
    {
        return $query->where('statut', 'Actif');
    }

    public function scopeDisponibles($query)
    {
        return $query->where('disponible', true);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (Getters)
    |--------------------------------------------------------------------------
    */

    /**
     * URL de la photo.
     * Usage : $agent->photo_url
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->photo && Storage::disk('public')->exists($this->photo)) {
                    return asset('storage/' . $this->photo);
                }
                return asset('img/default-avatar.png'); 
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIQUE MÉTIER
    |--------------------------------------------------------------------------
    */

    public function peutRecevoirVisiteur(): bool
    {
        return $this->statut === 'Actif' && $this->disponible;
    }
}