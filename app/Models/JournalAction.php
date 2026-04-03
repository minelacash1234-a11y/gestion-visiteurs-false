<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class JournalAction extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     */
    protected $table = 'journaux_actions';

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'user_id',
        'action',
        'module',
        'adresse_ip'
    ];

    /**
     * Boot du modèle : Remplissage automatique des données contextuelles.
     */
    protected static function booted()
    {
        static::creating(function ($journal) {
            // Assigne l'utilisateur connecté s'il n'est pas déjà défini
            if (Auth::check() && !$journal->user_id) {
                $journal->user_id = Auth::id();
            }

            // Assigne l'adresse IP automatiquement si elle est vide
            if (!$journal->adresse_ip) {
                $journal->adresse_ip = request()->ip();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Relation avec l'utilisateur (Agent/Administrateur).
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Système'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (Formatting FCPB)
    |--------------------------------------------------------------------------
    */

    /**
     * Badge de couleur pour le module (Interface FCPB).
     */
    public function getModuleBadgeAttribute(): string
    {
        $color = match(strtolower($this->module)) {
            'visites'  => 'success',
            'badges'   => 'primary',
            'agents'   => 'info',
            'securité' => 'danger',
            default    => 'secondary'
        };

        return sprintf('<span class="badge bg-%s">%s</span>', $color, strtoupper($this->module));
    }
}