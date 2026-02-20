<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'salle_id',
        'user_id',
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
        // On garde les heures en string pour les comparaisons simples ou Carbon
    ];

    /**
     * Relation : Une réservation appartient à une salle.
     */
    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    /**
     * FIX : Relation pour le contrôleur (with(['user']))
     * L'utilisateur qui a créé la réservation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Vérifie s'il existe un conflit de salle pour un créneau donné.
     */
    public static function existeConflit($salleId, $date, $debut, $fin)
    {
        return self::where('salle_id', $salleId)
            ->where('date_reservation', $date)
            ->where(function ($query) use ($debut, $fin) {
                $query->where('heure_debut', '<', $fin)
                      ->where('heure_fin', '>', $debut);
            })->exists();
    }

    /**
     * ACCESSEUR : $reservation->est_en_cours
     */
    public function getEstEnCoursAttribute(): bool
    {
        $maintenant = Carbon::now();
        $aujourdhui = $maintenant->toDateString();
        $heureActuelle = $maintenant->format('H:i:s');

        return ($this->date_reservation->format('Y-m-d') === $aujourdhui) &&
               ($heureActuelle >= $this->heure_debut && $heureActuelle <= $this->heure_fin);
    }

    /**
     * Validation stricte des règles institutionnelles [cite: 2026-02-09].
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
        // Logique : Le créneau est invalide s'il n'est pas entièrement AVANT 12:30 
        // ET n'est pas entièrement APRÈS 13:30.
        if (!($fin <= '12:30' || $debut >= '13:30')) {
            return "Impossible : le créneau chevauche l'heure de pause (12h30 - 13h30).";
        }

        return null;
    }
}