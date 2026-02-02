<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',        // admin, superviseur, agent
        'is_active',   // Pour bloquer l'accès à un agent sans supprimer son compte
        'last_login_at'
    ];

    /**
     * Les attributs à masquer pour la sérialisation (API/JSON).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les attributs à caster.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    // --- RELATIONS ---

    /**
     * Récupérer les actions d'audit effectuées par cet utilisateur.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * Récupérer les visites enregistrées par cet utilisateur (agent).
     */
    public function visitesEnregistrees(): HasMany
    {
        return $this->hasMany(Visite::class, 'user_id');
    }

    // --- LOGIQUE DE RÔLES (ACL) ---

    /**
     * Vérifier si l'utilisateur est administrateur.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifier si l'utilisateur est un superviseur.
     */
    public function isSuperviseur(): bool
    {
        return $this->role === 'superviseur' || $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur est un agent standard.
     */
    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    // --- SCOPES (Filtres de requêtes) ---

    /**
     * Filtrer uniquement les utilisateurs actifs.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}