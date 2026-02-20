<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Salle extends Model
{
    use HasFactory;

    protected $table = 'salles';

    /**
     * 1. Attributs assignables
     */
    protected $fillable = [
        'nom',
        'batiment',
        'etage',          // Assurez-vous que cette colonne existe en BD (string ou int)
        'type',
        'capacite',
        'capacite_max',
        'places_occupees',
        'statut',
    ];

    /**
     * 2. Valeurs par défaut
     */
    protected $attributes = [
        'statut' => 'Libre',
        'type' => 'Réunion',
        'capacite' => 1,
        'capacite_max' => 2,
        'places_occupees' => 0,
        'etage' => 'RDC', // Valeur par défaut pour éviter le vide
    ];

    protected $casts = [
        'capacite' => 'integer',
        'capacite_max' => 'integer',
        'places_occupees' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | LOGIQUE DE STATUT AUTOMATIQUE & RÈGLES HORAIRES
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($salle) {
            $now = Carbon::now();
            $heureActuelle = $now->format('H:i');
            $jourSemaine = $now->dayOfWeek; // 0 = Dimanche, 6 = Samedi

            // 1. GESTION DES HORAIRES DE FERMETURE (Selon vos consignes)
            // Personne n'est au travail entre 16h00 et 08h00 ou le Weekend
            if (
                $heureActuelle >= '16:00' || 
                $heureActuelle < '08:00' || 
                in_array($jourSemaine, [0, 6])
            ) {
                $salle->statut = 'Maintenance'; // Ou un statut "Fermé"
                return;
            }

            // 2. PAUSE DÉJEUNER (12h30 - 13h30)
            if ($heureActuelle >= '12:30' && $heureActuelle <= '13:30') {
                $salle->statut = 'Maintenance'; 
                return;
            }

            // 3. LOGIQUE D'OCCUPATION SI OUVERT
            if ($salle->statut === 'Maintenance') return; 

            if ($salle->places_occupees >= $salle->capacite) {
                $salle->statut = 'Occupée';
            } elseif ($salle->places_occupees > 0) {
                $salle->statut = 'Partielle';
            } else {
                // Vérification des réservations actives
                $hasReservation = \App\Models\Reservation::where('salle_id', $salle->id)
                    ->whereDate('date_reservation', today())
                    ->where('heure_debut', '<=', $heureActuelle)
                    ->where('heure_fin', '>=', $heureActuelle)
                    ->exists();

                $salle->statut = $hasReservation ? 'Réservée' : 'Libre';
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function reservations(): HasMany {
        return $this->hasMany(Reservation::class, 'salle_id');
    }

    public function visites(): HasMany {
        return $this->hasMany(Visite::class, 'salle_id');
    }

    public function agents(): HasMany {
        return $this->hasMany(Agent::class, 'salle_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (Pour l'affichage)
    |--------------------------------------------------------------------------
    */

    /**
     * Correction de l'affichage de l'étage
     * Si l'étage est vide en BD, on retourne "RDC" ou "N/A" au lieu de rien
     */
    public function getEtageAttribute($value)
    {
        return $value ?? 'RDC';
    }

    public function getTauxOccupationAttribute(): int {
        if ($this->capacite <= 0) return 0;
        return (int) (($this->places_occupees / $this->capacite) * 100);
    }

    public function getCouleurStatutAttribute(): string {
        return match($this->statut) {
            'Libre'       => 'success', 
            'Occupée'     => 'danger',  
            'Réservée'    => 'warning', 
            'Maintenance' => 'secondary', 
            'Partielle'   => 'info',
            default       => 'dark',
        };
    }
}