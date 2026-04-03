<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nom de la table associée au modèle.
     */
    protected $table = 'utilisateurs';

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',   // admin, agent, responsable
        'status', // actif, inactif
    ];

    /**
     * Les attributs à masquer pour les tableaux et API.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les types de conversion (Casts).
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
    ];

    /**
     * Boot du modèle pour le Journal d'Audit FCPB.
     */
    protected static function booted()
    {
        // 1. JOURNAL D'AUDIT : CRÉATION
        static::created(function ($user) {
            self::logAction('UTILISATEUR_CRÉÉ', "Création du compte : {$user->email} (Rôle: {$user->role})");
        });

        // 2. JOURNAL D'AUDIT : MODIFICATION
        static::updated(function ($user) {
            if ($user->isDirty('role') || $user->isDirty('status')) {
                self::logAction('UTILISATEUR_MAJ', "Modification des accès/statut pour : {$user->email}");
            }
        });

        // 3. JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($user) {
            self::logAction('UTILISATEUR_SUPPRIMÉ', "Suppression du compte : {$user->email}");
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
    | SCOPES & LOGIQUE MÉTIER
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si l'utilisateur est un administrateur.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifie si le compte est actif.
     */
    public function isActif(): bool
    {
        return $this->status === 'actif';
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Relation avec les logs d'audit.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    /**
     * Relation avec les actions enregistrées (si applicable).
     */
    public function journauxActions(): HasMany
    {
        return $this->hasMany(JournalAction::class, 'user_id');
    }
}