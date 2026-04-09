<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     * AJOUT : agent_id intégré à la liste.
     */
    protected $fillable = [
        'salle_id',
        'user_id',
        'agent_id', // Ajouté pour l'agent demandeur
        'titre',
        'date_reservation',
        'heure_debut',
        'heure_fin',
        'description'
    ];

    /**
     * Casts automatiques.
     */
    protected $casts = [
        'date_reservation' => 'date',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    /**
     * Boot du modèle pour le Journal d'Audit FCPB.
     */
    protected static function booted()
    {
        // 1. JOURNAL D'AUDIT : CRÉATION
        static::created(function ($reservation) {
            self::logAction('RÉSERVATION_CRÉÉE', "Salle réservée : {$reservation->titre} (Date: {$reservation->date_reservation->format('d/m/Y')})");
        });

        // 2. JOURNAL D'AUDIT : MODIFICATION
        static::updated(function ($reservation) {
            self::logAction('RÉSERVATION_MAJ', "Modification de la réservation #{$reservation->id}");
        });

        // 3. JOURNAL D'AUDIT : SUPPRESSION
        static::deleted(function ($reservation) {
            self::logAction('RÉSERVATION_ANNULÉE', "Annulation de la réservation : {$reservation->titre}");
        });
    }

    /**
     * Enregistrement dans la table audit_logs (Standard FCPB).
     */
    protected static function logAction($action, $details)
    {
        // Vérification si l'utilisateur est authentifié pour l'audit
        $userId = Auth::id() ?? 1; 

        DB::table('audit_logs')->insert([
            'user_id'    => $userId,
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

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Utilisateur inconnu'
        ]);
    }

    /**
     * Relation avec l'agent demandeur.
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id')->withDefault([
            'nom_complet' => 'Agent non spécifié'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIQUE MÉTIER & VALIDATION
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie s'il existe un conflit de salle pour un créneau donné.
     */
    public static function existeConflit($salleId, $date, $debut, $fin, $excludeId = null)
    {
        $query = self::where('salle_id', $salleId)
            ->where('date_reservation', $date)
            ->where(function ($query) use ($debut, $fin) {
                $query->where('heure_debut', '<', $fin)
                      ->where('heure_fin', '>', $debut);
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Validation stricte des règles institutionnelles.
     */
    public static function validerReglesHoraires($date, $debut, $fin)
    {
        $dateCarbon = Carbon::parse($date);
        
        // 1. Interdiction les samedis et dimanches
        if ($dateCarbon->isWeekend()) {
            return "Opération impossible : personne n'est au travail les samedis et dimanches.";
        }

        // 2. Interdiction hors des heures de service (08h00 - 16h00)
        if ($debut < '08:00' || $fin > '16:00') {
            return "Les réservations ne sont autorisées qu'entre 08h00 et 16h00.";
        }

        // 3. Interdiction durant la pause déjeuner (12h30 - 13h30)
        if (!($fin <= '12:30' || $debut >= '13:30')) {
            return "Impossible : le créneau chevauche l'heure de pause (12h30 - 13h30).";
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si la réservation est actuellement en cours.
     */
    public function getEstEnCoursAttribute(): bool
    {
        $maintenant = Carbon::now();
        $aujourdhui = $maintenant->toDateString();
        $heureActuelle = $maintenant->format('H:i:s');

        return ($this->date_reservation->format('Y-m-d') === $aujourdhui) &&
               ($heureActuelle >= $this->heure_debut && $heureActuelle <= $this->heure_fin);
    }
}