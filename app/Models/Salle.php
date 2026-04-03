<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        'statut', // 'Auto', 'Maintenance', 'Sécurité'
        'commentaire_technique', 
    ];

    protected $attributes = [
        'statut' => 'Auto', 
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
     * Boot du modèle pour le Journal d'Audit et la logique automate.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($salle) {
            // Nettoyage de sécurité
            if (empty($salle->statut)) {
                $salle->statut = 'Auto';
            }

            // Détection du changement de statut manuel (Logique Métier)
            if ($salle->isDirty('statut') && in_array($salle->statut, ['Maintenance', 'Sécurité'])) {
                // On clôture les visites sans déclencher de nouveaux événements de sauvegarde
                static::withoutEvents(function () use ($salle) {
                    $salle->cloturerVisitesEnCours("Fermeture manuelle : {$salle->statut}");
                });
            }
        });

        // --- JOURNAL D'AUDIT FCPB ---
        static::created(function ($salle) {
            self::logAction('SALLE_CRÉÉE', "Nouvelle salle ajoutée : {$salle->nom} ({$salle->batiment})");
        });

        static::updated(function ($salle) {
            if ($salle->isDirty('statut')) {
                $old = $salle->getOriginal('statut');
                $new = $salle->statut;
                self::logAction('SALLE_MODE_CHANGÉ', "Salle {$salle->nom} : passage du mode {$old} au mode {$new}");
            }
        });

        static::deleted(function ($salle) {
            self::logAction('SALLE_SUPPRIMÉE', "Salle retirée du système : {$salle->nom}");
        });
    }

    /**
     * Enregistrement dans la table audit_logs (Standard FCPB).
     */
    protected static function logAction($action, $details)
    {
        DB::table('audit_logs')->insert([
            'user_id'    => Auth::id(),
            'action'     => $action,
            'details'    => $details,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * ACCESSEUR CRITIQUE : getStatutReelAttribute
     * Calcule le statut dynamiquement sans modifier la base.
     */
    public function getStatutReelAttribute(): string
    {
        // 1. PRIORITÉ : Statut manuel
        if (in_array($this->statut, ['Maintenance', 'Sécurité'])) {
            return $this->statut;
        }

        // 2. PRIORITÉ : Capacité atteinte
        if ($this->places_occupees >= $this->capacite && $this->capacite > 0) {
            return 'Occupée';
        }

        // 3. PRIORITÉ : Occupation partielle
        if ($this->places_occupees > 0) {
            return 'Partielle';
        }

        // 4. PRIORITÉ : Réservations actives
        $maintenant = now();
        $hasReservation = Reservation::where('salle_id', $this->id)
            ->whereDate('date_reservation', $maintenant->toDateString())
            ->where('heure_debut', '<=', $maintenant->toTimeString())
            ->where('heure_fin', '>=', $maintenant->toTimeString())
            ->exists();

        if ($hasReservation) {
            return 'Réservée';
        }

        return 'Libre';
    }

    /**
     * Clôture les visites et libère les badges.
     */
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
            
        } catch (\Exception $e) {
            Log::error("Erreur clôture automatique Salle {$this->id}: " . $e->getMessage());
        }
    }

    /* --- RELATIONS --- */
    public function visites(): HasMany { return $this->hasMany(Visite::class, 'salle_id'); }
    public function reservations(): HasMany { return $this->hasMany(Reservation::class, 'salle_id'); }
    public function agents(): HasMany { return $this->hasMany(Agent::class, 'salle_id'); }

    /* --- ACCESSEURS D'AFFICHAGE --- */
    
    public function getCouleurStatutAttribute(): string {
        return match($this->statut_reel) {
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