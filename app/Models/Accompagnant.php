<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Accompagnant extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés massivement.
     */
    protected $fillable = [
        'visite_id',
        'nom_complet',
        'type_piece',
        'numero_piece',
        'photo_cnib',
    ];

    /**
     * Relation : Un accompagnant appartient à une visite.
     */
    public function visite(): BelongsTo
    {
        return $this->belongsTo(Visite::class, 'visite_id');
    }

    /**
     * ACCESSEUR : Génère l'URL complète de la photo CNIB.
     * Utilisation dans Blade : <img src="{{ $accompagnant->photo_url }}">
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->photo_cnib && Storage::disk('public')->exists($this->photo_cnib)) {
                    return asset('storage/' . $this->photo_cnib);
                }
                
                // Retourne une image par défaut ou un placeholder
                return asset('images/default-cnib.png');
            }
        );
    }

    /**
     * BOOT METHOD : Sécurité et Nettoyage.
     * Supprime le fichier physique si l'accompagnant est supprimé.
     */
    protected static function boot()
    {
        parent::boot();

        // Nettoyage automatique du stockage lors de la suppression
        static::deleting(function ($accompagnant) {
            if ($accompagnant->photo_cnib) {
                Storage::disk('public')->delete($accompagnant->photo_cnib);
            }
        });
    }
}