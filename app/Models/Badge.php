<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
// CORRECTION : Le fichier est dans App\Models\Visite et non App\Models\Gestion\Visite
use App\Models\Visite; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Badge extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * La table associée au modèle.
     */
    protected $table = 'badges';

    /**
     * Les attributs qui peuvent être assignés en masse.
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
     * Boot du modèle pour le formatage et le Journal d'Audit.
     */
    protected static function booted()
    {
        // 1. FORMATAGE AUTOMATIQUE (ex: b003 -> B003)
        static::saving(function ($badge) {
            if ($badge->code_badge) {
                $badge->code_badge = strtoupper(trim($badge->code_badge));
            }
        });

        // 2. JOURNAL d'AUDIT : CRÉATION
        static::created(function ($badge) {
            self::logAction('BADGE_ENREGISTRÉ', "Nouveau badge ajouté au système : {$badge->code_badge}");
        });

        // 3. JOURNAL d'AUDIT : MODIFICATION (Ex: Changement de statut lors d'une visite)
        static::updated(function ($badge) {
            if ($badge->isDirty('statut')) {
                $old = $badge->getOriginal('statut');
                $new = $badge->statut;
                self::logAction('BADGE_STATUT', "Le badge {$badge->code_badge} est passé de {$old} à {$new}");
            }
        });

        // 4. JOURNAL d'AUDIT : SUPPRESSION
        static::deleted(function ($badge) {
            self::logAction('BADGE_SUPPRIMÉ', "Badge retiré du système : {$badge->code_badge}");
        });
    }

    /**
     * Enregistrement dans la table audit_logs (Standard FCPB)
     */
    protected static function logAction($action, $details)
    {
        // Utilisation de try/catch pour éviter de bloquer l'app si la table audit_logs a un souci
        try {
            DB::table('audit_logs')->insert([
                'user_id'    => Auth::id(),
                'action'     => $action,
                'details'    => $details,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            // On peut loguer l'erreur en interne sans interrompre l'utilisateur
            \Illuminate\Support\Facades\Log::error("Erreur Audit Badge: " . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function visites()
    {
        // Liaison : 'code_badge' (badges) -> 'numero_badge' (visites)
        return $this->hasMany(Visite::class, 'numero_badge', 'code_badge');
    }

    public function visiteActuelle()
    {
        // Retourne la visite en cours pour ce badge
        return $this->hasOne(Visite::class, 'numero_badge', 'code_badge')
                    ->where('statut', 'en_cours')
                    ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES & ACCESSEURS
    |--------------------------------------------------------------------------
    */

    public function scopeDisponible($query)
    {
        return $query->where('statut', 'disponible');
    }

    public function scopeOccupe($query)
    {
        return $query->where('statut', 'occupe');
    }

    public function getEstDisponibleAttribute()
    {
        return $this->statut === 'disponible';
    }

    public function getTypeFormateAttribute()
    {
        return ucfirst($this->type);
    }
}