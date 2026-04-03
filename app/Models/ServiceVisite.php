<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceVisite extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée.
     */
    protected $table = 'service_visites';

    /**
     * Attributs assignables en masse.
     */
    protected $fillable = ['libelle'];

    /**
     * Boot du modèle pour le Journal d'Audit FCPB.
     */
    protected static function booted()
    {
        // 1. JOURNAL D'AUDIT : CRÉATION
        static::created(function ($service) {
            self::logAction('SERVICE_CRÉÉ', "Nouveau service ajouté : {$service->libelle}");
        });

        // 2. JOURNAL D'AUDIT : MODIFICATION (Renommage)
        static::updated(function ($service) {
            if ($service->isDirty('libelle')) {
                $ancien = $service->getOriginal('libelle');
                self::logAction('SERVICE_RENOMMÉ', "Le service '{$ancien}' est devenu '{$service->libelle}'");
            }
        });

        // 3. JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($service) {
            self::logAction('SERVICE_SUPPRIMÉ', "Service supprimé : {$service->libelle}");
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
     * Relation : Un service peut avoir plusieurs visites associées.
     */
    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class, 'service_id');
    }
}