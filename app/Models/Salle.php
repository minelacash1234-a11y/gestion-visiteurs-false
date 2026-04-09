<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\{Log, Auth, DB};

/**
 * Modèle Salle - Gestionnaire d'espace et automate de statut.
 */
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
        'statut' => 'Auto', 
        'type' => 'Bureau', 
        'places_occupees' => 0,
        'etage' => '0',
        'capacite' => 0,
        'capacite_max' => 0,
    ];

    protected $casts = [
        'capacite' => 'integer',
        'capacite_max' => 'integer',
        'places_occupees' => 'integer',
    ];

    /**
     * Boot du modèle : Gestion de l'audit et des états.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($salle) {
            // CORRECTION : On ne force plus la capacité à 0 pour les bureaux,
            // sinon le système croit que la salle est pleine (0/0).
            if (empty($salle->statut)) {
                $salle->statut = 'Auto';
            }
        });

        static::updated(function ($salle) {
            if ($salle->wasChanged('statut') && in_array($salle->statut, ['Maintenance', 'Sécurité'])) {
                $salle->cloturerVisitesEnCours("Fermeture système : {$salle->statut}");
            }
        });

        static::created(fn($salle) => self::logAction('SALLE_CRÉÉE', "Salle {$salle->nom} ajoutée."));
        static::deleted(fn($salle) => self::logAction('SALLE_SUPPRIMÉE', "Salle {$salle->nom} retirée."));
    }

    /* --- ACCESSEURS DYNAMIQUES (LOGIQUE MÉTIER) --- */

    /**
     * Retourne le nombre d'agents rattachés à ce bureau.
     */
    public function getNombrePersonnelTotalAttribute(): int
    {
        return $this->agents()->count();
    }

    /**
     * Retourne le nombre d'agents actuellement occupés par un visiteur.
     */
    public function getNombreAgentsOccupesAttribute(): int
    {
        // On compte les agents de cette salle qui ont au moins une visite active
        return Agent::where('salle_id', $this->id)
            ->whereHas('visites', fn($q) => $q->where('statut', 'en_cours'))
            ->count();
    }

    /**
     * Affichage pour la colonne OCCUPATION (ex: 1/2 AGENTS)
     */
    public function getOccupationDynamiqueAttribute(): string
    {
        $total = $this->nombre_personnel_total;
        $occupes = $this->nombre_agents_occupes;

        return "{$occupes}/{$total} AGENTS";
    }

    /**
     * Statut Réel pour les badges de couleur.
     */
    public function getStatutReelAttribute(): string
    {
        if (in_array($this->statut, ['Maintenance', 'Sécurité'])) {
            return $this->statut;
        }

        if ($this->type === 'Bureau') {
            $total = $this->nombre_personnel_total;
            
            // Si aucun agent n'est affecté au bureau, il est "Libre" par défaut
            if ($total === 0) return 'Libre';

            $occupes = $this->nombre_agents_occupes;
            
            // La salle est occupée SEULEMENT si tous les agents ont un visiteur
            return ($occupes < $total) ? 'Libre' : 'Occupée';
        }

        return ($this->places_occupees > 0) ? 'Partielle' : 'Libre';
    }

    /* --- ACTIONS --- */

    public function cloturerVisitesEnCours($motif = 'Fermeture forcée')
    {
        DB::transaction(function () use ($motif) {
            $visites = Visite::where('salle_id', $this->id)->where('statut', 'en_cours')->get();
            foreach ($visites as $visite) {
                if ($visite->badge) $visite->badge->update(['statut' => 'disponible']);
                $visite->update(['heure_sortie' => now(), 'statut' => 'termine', 'motif_sortie' => $motif]);
            }
        });
    }

    protected static function logAction($action, $details)
    {
        try {
            DB::table('audit_logs')->insert([
                'user_id' => Auth::id(),
                'action' => $action,
                'details' => $details,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);
        } catch (\Exception $e) { Log::error("Audit Salle Error: " . $e->getMessage()); }
    }

    /* --- RELATIONS --- */
    public function visites(): HasMany { return $this->hasMany(Visite::class, 'salle_id'); }
    public function agents(): HasMany { return $this->hasMany(Agent::class, 'salle_id'); }

    /* --- COULEURS UI --- */
    public function getCouleurStatutAttribute(): string {
        return match($this->statut_reel) {
            'Libre' => 'success', 
            'Occupée' => 'danger', 
            'Maintenance' => 'secondary', 
            'Sécurité' => 'dark', 
            default => 'info',
        };
    }
}