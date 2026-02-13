<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricule',
        'nom_complet',
        'fonction',
        'telephone',
        'email',
        'photo',
        'role',
        'statut',
        'salle_id',
        'disponible',
        'user_id'
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'salle_id'   => 'integer',
        'user_id'    => 'integer',
    ];

    /**
     * LOGIQUE D'AUTO-GÉNÉRATION DU MATRICULE
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($agent) {
            if (empty($agent->matricule)) {
                $annee = date('Y');
                // On cherche le dernier matricule de cette année uniquement
                $dernierAgent = self::where('matricule', 'LIKE', "AG-$annee-%")
                                    ->orderBy('matricule', 'desc')
                                    ->first();

                $nombre = 1;
                if ($dernierAgent) {
                    // Extraction sécurisée du numéro (les 4 derniers chiffres)
                    $parties = explode('-', $dernierAgent->matricule);
                    $nombre = ((int) end($parties)) + 1;
                }
                
                $agent->matricule = 'AG-' . $annee . '-' . str_pad($nombre, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class, 'agent_id');
    }

    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class, 'agent_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (Getters)
    |--------------------------------------------------------------------------
    */

    /**
     * URL de la photo avec Fallback dynamique.
     * Usage : $agent->photo_url
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->photo && Storage::disk('public')->exists($this->photo)) {
                    return asset('storage/' . $this->photo);
                }
                // Fallback : Initiales de l'agent si pas de photo
                return "https://ui-avatars.com/api/?name=" . urlencode($this->nom_complet) . "&background=2d8a42&color=fff&size=128";
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIQUE MÉTIER (Horaires & Disponibilité)
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si l'agent est dans ses heures de service.
     * Contraintes : Pas de RDV entre 12h30-13h30, après 16h00, et week-end.
     */
    public function estDansLesHeuresDeTravail(): bool
    {
        $maintenant = Carbon::now();
        $heure = $maintenant->format('H:i');

        // 1. Vérification Week-end
        if ($maintenant->isWeekend()) {
            return false;
        }

        // 2. Vérification Heure de fin (après 16h00)
        if ($heure >= '16:00') {
            return false;
        }

        // 3. Vérification Pause Déjeuner (12h30 - 13h30)
        if ($heure >= '12:30' && $heure <= '13:30') {
            return false;
        }

        return true;
    }

    public function peutRecevoirVisiteur(): bool
    {
        return $this->statut === 'Actif' 
               && $this->disponible 
               && $this->estDansLesHeuresDeTravail();
    }
}