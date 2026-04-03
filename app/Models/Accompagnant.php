<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
     * BOOT METHOD : Sécurité, Nettoyage et Audit.
     */
    protected static function boot()
    {
        parent::boot();

        // 1. JOURNAL D'AUDIT : CRÉATION
        static::created(function ($accompagnant) {
            self::logAction('CRÉATION', "Accompagnant ajouté : {$accompagnant->nom_complet} (Visite ID: {$accompagnant->visite_id})");
        });

        // 2. JOURNAL D'AUDIT & NETTOYAGE : SUPPRESSION
        static::deleting(function ($accompagnant) {
            // Audit de la suppression
            self::logAction('SUPPRESSION', "Accompagnant supprimé : {$accompagnant->nom_complet}");

            // Nettoyage physique du fichier photo
            if ($accompagnant->photo_cnib) {
                Storage::disk('public')->delete($accompagnant->photo_cnib);
            }
        });
    }

    /**
     * Enregistrement dans la table audit_logs (Charte FCPB)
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

    /**
     * Relation : Un accompagnant appartient à une visite.
     */
    public function visite(): BelongsTo
    {
        return $this->belongsTo(Visite::class, 'visite_id');
    }

    /**
     * ACCESSEUR : Génère l'URL complète de la photo CNIB.
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->photo_cnib && Storage::disk('public')->exists($this->photo_cnib)) {
                    return asset('storage/' . $this->photo_cnib);
                }
                
                // Placeholder par défaut
                return asset('images/default-cnib.png');
            }
        );
    }
}