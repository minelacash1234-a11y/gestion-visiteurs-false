<?php

namespace App\Models;

// Utilisation de Authenticatable pour permettre la connexion à l'interface FCPB
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nom de la table associée au modèle.
     */
    protected $table = 'utilisateurs';

    /**
     * Les attributs assignables en masse.
     * Note : Utilisation de 'status' pour correspondre à votre base de données (Erreur SQL 1054).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',   // admin, agent, responsable
        'status', // Correspond à la colonne existante en base de données
    ];

    /**
     * Les attributs à masquer.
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
        'password' => 'hashed', 
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Vérifie si l'utilisateur est un administrateur.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifie si le compte est autorisé à se connecter.
     */
    public function isActif(): bool
    {
        // On vérifie 'status' (version SQL)
        return $this->status === 'actif';
    }

    /**
     * Relation avec les logs d'audit.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}