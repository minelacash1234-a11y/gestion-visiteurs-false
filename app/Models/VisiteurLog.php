<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle pour l'historique des actions de sécurité sur les visiteurs.
 */
class VisiteurLog extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée.
     * @var string
     */
    protected $table = 'visiteur_logs';

    /**
     * Les attributs qui sont assignables en masse.
     * @var array
     */
    protected $fillable = [
        'visiteur_id',
        'user_id',
        'action',
        'motif',
    ];

    /**
     * 1. Relation : Récupérer le visiteur concerné.
     * Usage : $log->visiteur->nom
     */
    public function visiteur(): BelongsTo
    {
        return $this->belongsTo(Visiteur::class, 'visiteur_id');
    }

    /**
     * 2. Relation : Récupérer l'utilisateur (agent) qui a fait l'action.
     * Usage : $log->user->name
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * ACCESSEUR : Formater l'affichage du statut avec une couleur Bootstrap.
     * Utile pour afficher directement dans une vue Blade.
     */
    public function getBadgeColorAttribute(): string
    {
        return $this->action === 'bloque' ? 'danger' : 'success';
    }

    /**
     * ACCESSEUR : Traduire l'action pour l'affichage.
     */
    public function getActionTexteAttribute(): string
    {
        return $this->action === 'bloque' ? 'Blocage' : 'Réactivation';
    }
}