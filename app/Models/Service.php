<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    /**
     * La table associée au modèle.
     * @var string
     */
    protected $table = 'services';

    /**
     * Les attributs qui sont assignables en masse.
     * @var array
     */
    protected $fillable = [
        'nom',
        'code',
        'responsable',
        'description',
        'est_actif'
    ];

    /**
     * Les attributs qui doivent être castés.
     * @var array
     */
    protected $casts = [
        'est_actif' => 'boolean',
    ];

    /**
     * --- RELATIONS ---
     */

    /**
     * Récupérer toutes les visites effectuées pour ce service.
     * * @return HasMany
     */
    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class, 'service_id');
    }

    /**
     * --- SCOPES ---
     */

    /**
     * Scope pour ne récupérer que les services actifs.
     */
    public function scopeActif($query)
    {
        return $query->where('est_actif', true);
    }

    /**
     * --- ACCESSEURS ---
     */

    /**
     * Retourne le nom du service avec son code entre parenthèses.
     * Exemple: "Ressources Humaines (RH)"
     */
    public function getNomCompletAttribute(): string
    {
        return $this->code ? "{$this->nom} ({$this->code})" : $this->nom;
    }
}