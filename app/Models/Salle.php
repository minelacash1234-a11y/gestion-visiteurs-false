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
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($salle) {
            /**
             * 1. CAS DE LA CRÉATION (Nouvelle salle)
             * Si la salle n'existe pas encore, on accepte le statut 'Libre' par défaut 
             * et on ignore l'automate pour permettre l'enregistrement initial.
             */
            if (!$salle->exists) {
                return true; 
            }

            /**
             * 2. DÉTECTION DU CHANGEMENT MANUEL
             * Si l'utilisateur modifie le statut (via le bouton ou la page show),
             * on valide son choix et on STOPE l'automate pour cette action.
             */
            if ($salle->isDirty('statut')) {
                if (in_array($salle->statut, ['Maintenance', 'Sécurité'])) {
                    $salle->cloturerVisitesEnCours("Fermeture manuelle : {$salle->statut}");
                }
                return true; // L'humain a priorité sur la machine
            }

            /**
             * 3. AUTOMATE TEMPOREL (Contraintes FCPB)
             * Ne s'exécute que si aucune modification manuelle n'est détectée.
             */
            $now = Carbon::now();
            $heureActuelle = $now->format('H:i');
            
            $isHorsHoraires = ($heureActuelle >= '16:00' || $heureActuelle < '08:00' || $now->isWeekend());
            $isPauseDejeuner = ($heureActuelle >= '12:30' && $heureActuelle <= '13:30');

            if ($isHorsHoraires || $isPauseDejeuner) {
                if ($salle->statut !== 'Maintenance') {
                    $salle->statut = 'Maintenance';
                    $salle->cloturerVisitesEnCours("Automate : Hors horaires / Pause");
                }
                return true;
            }

            /**
             * 4. GESTION PAR OCCUPATION (Pendant les heures d'ouverture)
             */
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
            
            return true;
        });
    }

    /**
     * Clôture proprement les visites et libère les badges
     */
    public function cloturerVisitesEnCours($motif = 'Fermeture forcée')
    {
        try {
            $visitesActives = \App\Models\Visite::where('salle_id', $this->id)
                ->where('statut', 'en_cours')
                ->get();

            if ($visitesActives->isNotEmpty()) {
                // Libération des badges
                $badgesIds = $visitesActives->pluck('badge_id');
                \App\Models\Badge::whereIn('id', $badgesIds)->update(['statut' => 'disponible']);

                // Clôture des visites
                \App\Models\Visite::whereIn('id', $visitesActives->pluck('id'))->update([
                    'heure_sortie' => now(),
                    'statut' => 'termine',
                    'motif_sortie' => $motif 
                ]);
            }

            $this->places_occupees = 0;
            
        } catch (\Exception $e) {
            Log::error("Erreur clôture automatique Salle {$this->id}: " . $e->getMessage());
        }
    }

    /* --- RELATIONS --- */
    public function visites(): HasMany { return $this->hasMany(Visite::class, 'salle_id'); }
    public function reservations(): HasMany { return $this->hasMany(Reservation::class, 'salle_id'); }
    public function agents(): HasMany { return $this->hasMany(Agent::class, 'salle_id'); }

    /* --- ACCESSEURS --- */
    public function getEtageFullAttribute(): string
    {
        $etage = trim($this->etage);
        if ($etage === '0' || strtolower($etage) === 'rdc') return 'RDC';
        if (is_numeric($etage)) {
            $suffixe = ($etage == 1) ? 'er étage' : 'ème étage';
            return $etage . ' ' . $suffixe;
        }
        return $etage;
    }

    public function getTauxOccupationAttribute(): int {
        if ($this->capacite <= 0) return 0;
        return (int) max(0, min(100, ($this->places_occupees / $this->capacite) * 100));
    }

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