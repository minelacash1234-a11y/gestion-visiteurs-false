<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs assignables en masse.
     * Ajout des champs 2FA pour la sécurité FCPB.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',                  // admin, superviseur, agent
        'status',                // actif, inactif
        'photo',                 
        'last_login_at',
        'login_code',            // <--- AJOUTÉ : Code 2FA
        'login_code_expires_at'  // <--- AJOUTÉ : Expiration 2FA
    ];

    /**
     * Les attributs à masquer pour la sérialisation.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'login_code',            // <--- SÉCURITÉ : Masquer le code dans les exports API/Logs
    ];

    /**
     * Les attributs à caster.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'login_code_expires_at' => 'datetime', // <--- AJOUTÉ : Pour manipuler comme un objet Carbon
    ];

    // --- RELATIONS ---

    /**
     * Récupérer les actions d'audit effectuées par cet utilisateur.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    /**
     * Récupérer les visites enregistrées par cet utilisateur (agent).
     */
    public function visitesEnregistrees(): HasMany
    {
        return $this->hasMany(Visite::class, 'user_id');
    }

    // --- LOGIQUE DE SÉCURITÉ & RÔLES ---

    /**
     * Vérifier si le code 2FA est toujours valide.
     */
    public function isLoginCodeValid(): bool
    {
        return $this->login_code_expires_at && $this->login_code_expires_at->isFuture();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuperviseur(): bool
    {
        // Un admin a par défaut les droits de superviseur
        return in_array($this->role, ['superviseur', 'admin']);
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    /**
     * Vérifier si l'utilisateur est actif
     */
    public function isActive(): bool
    {
        return $this->status === 'actif';
    }

    // --- SCOPES (Filtres de recherche) ---

    /**
     * Filtrer uniquement les utilisateurs actifs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'actif');
    }
}