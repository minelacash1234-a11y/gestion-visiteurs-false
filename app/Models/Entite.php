<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Entite extends Model
{
    use HasFactory;

    /**
     * Force le nom de la table car Laravel cherche par défaut "entities".
     * Cela corrige l'erreur SQLSTATE[42S02] Table not found.
     */
    protected $table = 'entites'; 

    /**
     * Liste des champs que l'on peut remplir via Entite::create().
     */
    protected $fillable = ['nom', 'adresse', 'code'];

    /**
     * Boot du modèle pour le Journal d'Audit FCPB.
     */
    protected static function booted()
    {
        // 1. JOURNAL D'AUDIT : CRÉATION
        static::created(function ($entite) {
            self::logAction('ENTITÉ_CRÉÉE', "Nouvelle entité racine ajoutée : {$entite->nom} (Code: {$entite->code})");
        });

        // 2. JOURNAL D'AUDIT : MODIFICATION
        static::updated(function ($entite) {
            $changes = array_keys($entite->getChanges());
            unset($changes[array_search('updated_at', $changes)]); // On ignore le timestamp
            
            if (!empty($changes)) {
                self::logAction('ENTITÉ_MAJ', "Entité '{$entite->nom}' modifiée. Champs impactés : " . implode(', ', $changes));
            }
        });

        // 3. JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($entite) {
            self::logAction('ENTITÉ_SUPPRIMÉE', "Entité supprimée définitivement : {$entite->nom}");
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

    /**
     * Relation : Une entité possède plusieurs directions.
     * Crucial pour la cascade Direction > Service > Agent.
     */
    public function directions(): HasMany
    {
        return $this->hasMany(Direction::class, 'entite_id');
    }
}