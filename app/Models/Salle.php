<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class Salle extends Model
{
    use HasFactory;

    protected $table = 'salles';

    protected $fillable = [
        'nom', 
        'batiment', 
        'etage', 
        'type', 
        'capacite', 
        'capacite_max', 
        'places_occupees', 
        'statut',
        'commentaire_technique', 
    ];

    protected $attributes = [
        'statut' => 'Libre',
        'type' => 'Bureau', 
        'capacite' => 1,
        'capacite_max' => 2,
        'places_occupees' => 0,
        'etage' => '0',
    ];

    protected $casts = [
        'capacite' => 'integer',
        'capacite_max' => 'integer',
        'places_occupees' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'commentaire_technique' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($salle) {
            /**
             * 1. PRIORITÉ AU CHOIX MANUEL
             */
            if ($salle->isDirty('statut')) {
                if (in_array($salle->statut, ['Maintenance', 'Sécurité'])) {
                    $salle->cloturerVisitesEnCours("Fermeture manuelle : {$salle->statut}");
                }
                return true; 
            }

            /**
             * 2. AUTOMATE TEMPOREL (Horaires FCPB)
             */
            $now = Carbon::now();
            $heureActuelle = $now->format('H:i');
            $isWeekend = $now->isWeekend();

            $isHorsHoraires = ($heureActuelle >= '16:00' || $heureActuelle < '08:00' || $isWeekend);
            $isPauseDejeuner = ($heureActuelle >= '12:30' && $heureActuelle <= '13:30');

            if ($isHorsHoraires || $isPauseDejeuner) {
                if ($salle->statut !== 'Maintenance') {
                    $salle->statut = 'Maintenance';
                    $salle->cloturerVisitesEnCours("Automate : Hors horaires / Pause");
                }
                return true;
            }

            /**
             * 3. GESTION PAR OCCUPATION & RÉSERVATIONS
             */
            if ($salle->places_occupees >= $salle->capacite) {
                $salle->statut = 'Occupée';
            } elseif ($salle->places_occupees > 0) {
                $salle->statut = 'Partielle';
            } else {
                $hasReservation = \App\Models\Reservation::where('salle_id', $salle->id)
                    ->whereDate('date_reservation', today())
                    ->where('heure_debut', '<=', $heureActuelle)
                    ->where('heure_fin', '>=', $heureActuelle)
                    ->exists();

                $salle->statut = $hasReservation ? 'Réservée' : 'Libre';
            }
            
            return true;
        });
    }

    /**
     * Clôture proprement les visites et libère les badges
     */
    public function cloturerVisitesEnCours($motif = 'Fermeture forcée')
    {
        try {
            // 1. Libération des badges
            $badgesIds = \App\Models\Visite::where('salle_id', $this->id)
                ->where('statut', 'en_cours')
                ->pluck('badge_id');

            if ($badgesIds->isNotEmpty()) {
                \App\Models\Badge::whereIn('id', $badgesIds)->update(['statut' => 'disponible']);
            }

            // 2. Mise à jour des visites (motif_sortie est désormais géré en BDD)
            \App\Models\Visite::where('salle_id', $this->id)
                ->where('statut', 'en_cours')
                ->update([
                    'heure_sortie' => now(),
                    'statut' => 'termine',
                    'motif_sortie' => $motif 
                ]);

            $this->places_occupees = 0;
            
        } catch (\Exception $e) {
            Log::error("Erreur clôture automatique Salle {$this->id}: " . $e->getMessage());
        }
    }

    /* --- RELATIONS --- */

    public function visites(): HasMany {
        return $this->hasMany(Visite::class, 'salle_id');
    }

    public function reservations(): HasMany {
        return $this->hasMany(Reservation::class, 'salle_id');
    }

    public function agents(): HasMany {
        return $this->hasMany(Agent::class, 'salle_id');
    }

    /* --- ACCESSEURS --- */

    public function getEtageFullAttribute(): string
    {
        $etage = trim($this->etage);
        if ($etage === '0' || strtolower($etage) === 'rdc') return 'RDC';
        if (is_numeric($etage)) {
            return $etage . ($etage == 1 ? 'er étage' : 'ème étage');
        }
        return $etage;
    }

    public function getTauxOccupationAttribute(): int {
        $cap = $this->capacite > 0 ? $this->capacite : 1;
        return (int) max(0, min(100, ($this->places_occupees / $cap) * 100));
    }

    /**
     * Gère l'affichage des couleurs Bootstrap et sécurise le cas "INCONNU"
     */
    public function getCouleurStatutAttribute(): string {
        return match(trim($this->statut)) {
            'Libre'       => 'success', 
            'Occupée'     => 'danger',  
            'Réservée'    => 'warning', 
            'Maintenance' => 'secondary', 
            'Partielle'   => 'info',
            'Sécurité'    => 'dark',
            default       => 'secondary', 
        };
    }
}