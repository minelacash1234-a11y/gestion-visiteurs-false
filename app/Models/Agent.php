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

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class);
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
        // On utilise des guillemets pour la valeur 'Actif'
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
                return asset('img/default-avatar.png'); // Vérifiez que ce chemin existe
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