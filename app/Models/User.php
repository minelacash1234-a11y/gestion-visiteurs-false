<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs assignables en masse.
     * Synchronisé avec votre migration FCPB-Gestion-Visiteurs.
     */
    protected $fillable = [
        'nom_complet',           
        'email',
        'password',
        'role',                  // admin, agent, responsable
        'status',                // active, inactive
        'photo',                 
        'last_login_at',
        'login_code',            // Code 2FA généré lors du login
        'login_code_expires_at'  // Indispensable pour corriger l'erreur SQL Column Not Found
    ];

    /**
     * Les attributs à masquer pour la sérialisation.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'login_code',            
    ];

    /**
     * Les attributs à caster.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'login_code_expires_at' => 'datetime', // Transforme automatiquement la colonne SQL en objet Carbon
    ];

    /**
     * Boot du modèle pour le Journal d'Audit FCPB.
     */
    protected static function booted()
    {
        // 1. JOURNAL D'AUDIT : CRÉATION D'UN COMPTE
        static::created(function ($user) {
            self::logAction('COMPTE_CRÉÉ', "Nouvel utilisateur ajouté : {$user->email} avec le rôle {$user->role}");
        });

        // 2. JOURNAL D'AUDIT : MODIFICATION (Changement de rôle ou statut)
        static::updated(function ($user) {
            if ($user->isDirty('role')) {
                $oldRole = $user->getOriginal('role');
                self::logAction('RÔLE_MODIFIÉ', "Utilisateur {$user->email} : {$oldRole} -> {$user->role}");
            }

            if ($user->isDirty('status')) {
                self::logAction('STATUT_MODIFIÉ', "Compte {$user->email} passé en statut : {$user->status}");
            }
        });

        // 3. JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($user) {
            self::logAction('COMPTE_SUPPRIMÉ', "Suppression définitive du compte : {$user->email}");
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
     * Les visites gérées par cet agent.
     */
    public function visitesAsAgent(): HasMany
    {
        return $this->hasMany(Visite::class, 'agent_id');
    }

    /**
     * Les évaluations reçues par cet agent d'accueil.
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'agent_id');
    }

    /**
     * Historique des actions (audit) de l'utilisateur.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    /**
     * Les visites enregistrées par cet utilisateur (créateur du dossier).
     */
    public function visitesEnregistrees(): HasMany
    {
        return $this->hasMany(Visite::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS & LOGIQUE MÉTIER
    |--------------------------------------------------------------------------
    */

    /**
     * Retourne le nom complet (Accessor Laravel 9+ style).
     */
    protected function nomAffichage(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->nom_complet ?? 'Utilisateur Sans Nom',
        );
    }

    /**
     * Vérifie si le code de connexion est encore valide.
     */
    public function isLoginCodeValid(): bool
    {
        return $this->login_code && 
               $this->login_code_expires_at && 
               $this->login_code_expires_at->isFuture();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isResponsable(): bool
    {
        return $this->role === 'responsable';
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES (Filtres de requête)
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}