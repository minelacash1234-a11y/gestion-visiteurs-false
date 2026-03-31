<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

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
        // Assurez-vous que la table 'visites' possède bien une colonne 'agent_id'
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
     * Retourne le nom complet (Accesser Laravel 9+ style).
     */
    protected function nomAffichage(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->nom_complet,
        );
    }

    /**
     * Vérifie si le code de connexion est encore valide (utilisé dans LoginController).
     */
    public function isLoginCodeValid(): bool
    {
        return $this->login_code_expires_at && $this->login_code_expires_at->isFuture();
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

    /**
     * Scope pour ne récupérer que les utilisateurs actifs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}