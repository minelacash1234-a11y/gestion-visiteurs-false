<?php

namespace App\Models;

// Indispensable pour que Auth::attempt() fonctionne sur cette table
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nom de la table associée au modèle.
     * Note: Assurez-vous que cette table existe bien dans votre BD.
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
        'password' => 'hashed', // Laravel s'occupe du Hash automatiquement si besoin
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * SCOPES & LOGIQUE MÉTIER
     */

    // Vérifie si l'utilisateur est un administrateur
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Vérifie si le compte est actif
    public function isActif(): bool
    {
        return $this->status === 'actif';
    }

    /**
     * RELATIONS
     */

    // Relation avec les logs d'audit (pour voir les actions de cet utilisateur)
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}