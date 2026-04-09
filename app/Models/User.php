<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    // Suppression de SoftDeletes car vous ne voulez pas créer la migration correspondante
    use HasFactory, Notifiable;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'name', 
        'email',
        'password',
        'role',                  // admin, agent, responsable
        'status',                // active, inactive
        'photo',                 
        'last_login_at',
        'login_code',            
        'login_code_expires_at',
        'is_occupied'            // Ajouté ici pour permettre la mise à jour lors des visites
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
        'login_code_expires_at' => 'datetime',
        'is_occupied' => 'boolean', // Cast indispensable pour votre logique de badge
    ];

    /**
     * Boot du modèle pour le Journal d'Audit FCPB.
     */
    protected static function booted()
    {
        // 1. JOURNAL D'AUDIT : CRÉATION D'UN COMPTE
        static::created(function ($user) {
            self::logAction('COMPTE_CRÉÉ', "Nouvel utilisateur ajouté : {$user->email} avec le rôle {$user->role}", $user->id);
        });

        // 2. JOURNAL D'AUDIT : MODIFICATION
        static::updated(function ($user) {
            if ($user->isDirty('role')) {
                $oldRole = $user->getOriginal('role');
                self::logAction('RÔLE_MODIFIÉ', "Utilisateur {$user->email} : {$oldRole} -> {$user->role}");
            }

            if ($user->isDirty('status')) {
                self::logAction('STATUT_MODIFIÉ', "Compte {$user->email} passé en statut : {$user->status}");
            }
            
            // Audit pour le changement d'occupation (utile pour tracer les visites)
            if ($user->isDirty('is_occupied')) {
                $status = $user->is_occupied ? 'Occupé' : 'Libre';
                self::logAction('OCCUPATION_AGENT', "L'agent {$user->name} est désormais {$status}");
            }
        });

        // 3. JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($user) {
            self::logAction('COMPTE_SUPPRIMÉ', "Suppression du compte : {$user->email}");
        });
    }

    /**
     * Enregistrement dans la table audit_logs.
     */
    protected static function logAction($action, $details, $forcedUserId = null)
    {
        try {
            // Utilisation de Schema::hasTable pour éviter les erreurs lors du développement initial
            if (Schema::hasTable('audit_logs')) {
                DB::table('audit_logs')->insert([
                    'user_id'    => $forcedUserId ?? Auth::id(), 
                    'action'     => $action,
                    'details'    => $details,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (\Exception $e) {
            // On ignore silencieusement pour ne pas bloquer l'application si audit_logs est absente
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function visitesAsAgent(): HasMany
    {
        return $this->hasMany(Visite::class, 'agent_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'agent_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    public function visitesEnregistrees(): HasMany
    {
        return $this->hasMany(Visite::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS & LOGIQUE MÉTIER
    |--------------------------------------------------------------------------
    */

    protected function nomAffichage(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->name ?? 'Utilisateur Sans Nom',
        );
    }

    public function isLoginCodeValid(): bool
    {
        return $this->login_code && 
               $this->login_code_expires_at && 
               $this->login_code_expires_at->isFuture();
    }

    // Méthodes de vérification de rôles et statuts
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isResponsable(): bool { return $this->role === 'responsable'; }
    public function isAgent(): bool { return $this->role === 'agent'; }
    public function isActive(): bool { return $this->status === 'active'; }

    /**
     * Scope pour filtrer les utilisateurs actifs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}