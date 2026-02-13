<?php

namespace App\Models;

// On utilise Authenticatable pour permettre la connexion à l'interface FCPB
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Utilisateur extends Authenticatable
{
    use Notifiable;

    /**
     * Nom de la table associée au modèle.
     * Correspond à votre migration : 2025_12_17_101522_create_utilisateurs_table.php
     */
    protected $table = 'utilisateurs';

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status', // Actif / Inactif
    ];

    /**
     * Les attributs à masquer pour les tableaux (Sécurité).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les types de conversion (Casts).
     * Très important pour PHP 8.4 et la gestion des dates.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Hash automatique depuis Laravel 10+
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec les logs d'audit.
     * Permet de voir toutes les actions effectuées par cet utilisateur.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }
}