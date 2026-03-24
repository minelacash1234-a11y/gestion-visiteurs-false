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
        'statut', // Stocke le choix manuel : 'Auto', 'Maintenance', 'Sécurité'
        'commentaire_technique', 
    ];

    protected $attributes = [
        'statut' => 'Auto', // Changement : Par défaut en mode Auto pour laisser l'automate bosser
        'type' => 'Bureau', 
        'places_occupees' => 0,
        'etage' => '0',
    ];

    protected $casts = [
        'capacite' => 'integer',
        'capacite_max' => 'integer',
        'places_occupees' => 'integer',
    ];

    /**
     * ACCESSEUR CRITIQUE : getStatutReelAttribute
     * C'est ici que la magie opère. On ne modifie pas la base de données, 
     * on calcule le statut au moment de l'affichage.
     */
    public function getStatutReelAttribute(): string
    {
        // 1. PRIORITÉ : Statut manuel (Maintenance, Sécurité)
        if (in_array($this->statut, ['Maintenance', 'Sécurité'])) {
            return $this->statut;
        }

        // 2. PRIORITÉ : Capacité (10/10)
        if ($this->places_occupees >= $this->capacite && $this->capacite > 0) {
            return 'Occupée';
        }

        // 3. PRIORITÉ : Occupation partielle (ex: 1/10)
        if ($this->places_occupees > 0) {
            return 'Partielle';
        }

        // 4. PRIORITÉ : Réservations (RDV)
        $maintenant = now();
        $hasReservation = Reservation::where('salle_id', $this->id)
            ->whereDate('date_reservation', $maintenant->toDateString())
            ->where('heure_debut', '<=', $maintenant->toTimeString())
            ->where('heure_fin', '>=', $maintenant->toTimeString())
            // Optionnel : ->where('statut', 'Confirmé') 
            ->exists();

        if ($hasReservation) {
            return 'Réservée';
        }

        // PAR DÉFAUT
        return 'Libre';
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($salle) {
            // Nettoyage de sécurité
            if (empty($salle->statut)) {
                $salle->statut = 'Auto';
            }

            // Si on passe manuellement en Maintenance/Sécurité, on vide la salle
            if ($salle->isDirty('statut') && in_array($salle->statut, ['Maintenance', 'Sécurité'])) {
                // Utiliser une méthode statique ou un job pour éviter la récursion de saving()
                static::withoutEvents(function () use ($salle) {
                    $salle->cloturerVisitesEnCours("Fermeture manuelle : {$salle->statut}");
                });
            }
        });
    }

    public function cloturerVisitesEnCours($motif = 'Fermeture forcée')
    {
        try {
            $visitesActives = Visite::where('salle_id', $this->id)
                ->where('statut', 'en_cours')
                ->get();

            if ($visitesActives->isNotEmpty()) {
                $badgesIds = $visitesActives->pluck('badge_id')->filter();

                if ($badgesIds->isNotEmpty()) {
                    Badge::whereIn('id', $badgesIds)->update(['statut' => 'disponible']);
                }

                Visite::whereIn('id', $visitesActives->pluck('id'))->update([
                    'heure_sortie' => now(),
                    'statut' => 'termine',
                    'motif_sortie' => $motif 
                ]);
            }

            $this->places_occupees = 0;
            // On ne fait pas de $this->save() ici si on est déjà dans le hook saving() !
            
        } catch (\Exception $e) {
            Log::error("Erreur clôture automatique Salle {$this->id}: " . $e->getMessage());
        }
    }

    /* --- RELATIONS --- */
    public function visites(): HasMany { return $this->hasMany(Visite::class, 'salle_id'); }
    public function reservations(): HasMany { return $this->hasMany(Reservation::class, 'salle_id'); }
    public function agents(): HasMany { return $this->hasMany(Agent::class, 'salle_id'); }

    /* --- ACCESSEURS D'AFFICHAGE --- */
    
    // Pour afficher : $salle->couleur_statut
    public function getCouleurStatutAttribute(): string {
        return match($this->statut_reel) { // On se base sur le statut calculé
            'Libre'       => 'success', 
            'Occupée'     => 'danger',  
            'Réservée'    => 'warning', 
            'Maintenance' => 'secondary', 
            'Partielle'   => 'info',
            'Sécurité'    => 'dark',
            default       => 'success',
        };
    }

    public function getTauxOccupationAttribute(): int {
        if ($this->capacite <= 0) return 0;
        return (int) max(0, min(100, ($this->places_occupees / $this->capacite) * 100));
    }
}