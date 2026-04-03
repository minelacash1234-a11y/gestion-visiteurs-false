<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Direction extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     * Respecte la charte graphique FCPB (Vert et Blanc).
     */
    protected $fillable = [
        'entite_id', 
        'nom', 
        'chef_direction_nom', 
        'chef_direction_email', 
        'chef_direction_telephone', 
        'bureau_nom', 
        'etage'
    ];

    /**
     * Boot du modèle pour le Journal d'Audit.
     */
    protected static function booted()
    {
        // 1. JOURNAL D'AUDIT : CRÉATION
        static::created(function ($direction) {
            self::logAction('DIRECTION_CRÉÉE', "Nouvelle direction ajoutée : {$direction->nom}");
        });

        // 2. JOURNAL D'AUDIT : MODIFICATION
        static::updated(function ($direction) {
            $changes = array_keys($direction->getChanges());
            unset($changes[array_search('updated_at', $changes)]); // On ignore le timestamp
            
            if (!empty($changes)) {
                self::logAction('DIRECTION_MAJ', "Direction '{$direction->nom}' modifiée. Champs : " . implode(', ', $changes));
            }
        });

        // 3. JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($direction) {
            self::logAction('DIRECTION_SUPPRIMÉE', "Direction supprimée : {$direction->nom}");
        });
    }

    /**
     * Enregistrement dans la table audit_logs (Standard FCPB)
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

    /**
     * Une Direction appartient à une Entité.
     */
    public function entite(): BelongsTo
    {
        return $this->belongsTo(Entite::class, 'entite_id');
    }

    /**
     * Une Direction possède plusieurs Services.
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'direction_id');
    }

    /**
     * Relation directe vers les Agents via les Services.
     */
    public function agents(): HasManyThrough
    {
        return $this->hasManyThrough(Agent::class, Service::class, 'direction_id', 'service_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (LOGIQUE MÉTIER)
    |--------------------------------------------------------------------------
    */

    /**
     * Accesseur pour la localisation formatée.
     */
    public function getLocalisationCompleteAttribute(): string
    {
        $bureau = $this->bureau_nom ?? 'Bureau non défini';
        
        if ($this->etage === null || $this->etage === '' || $this->etage == 0 || strtolower($this->etage) == 'rdc') {
            $etageLabel = 'RDC';
        } else {
            $etageLabel = $this->etage . ($this->etage == 1 ? 'er' : 'e') . ' étage';
        }

        return "{$bureau} ({$etageLabel})";
    }
}