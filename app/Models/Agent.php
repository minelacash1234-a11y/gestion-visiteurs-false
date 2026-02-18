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
        'service_id', 
        'salle_id',
        'disponible',
        'user_id'
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'service_id' => 'integer',
        'salle_id'   => 'integer',
        'user_id'    => 'integer',
    ];

    /**
     * LOGIQUE D'AUTO-GÉNÉRATION DU MATRICULE
     * Format : FCPB-26-00X
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($agent) {
            if (empty($agent->matricule)) {
                $annee = date('y'); // '26' pour 2026
                $dernierAgent = self::where('matricule', 'LIKE', "FCPB-$annee-%")
                                    ->orderBy('id', 'desc')
                                    ->first();

                $nombre = 1;
                if ($dernierAgent) {
                    $parties = explode('-', $dernierAgent->matricule);
                    $nombre = ((int) end($parties)) + 1;
                }
                
                $agent->matricule = 'FCPB-' . $annee . '-' . str_pad($nombre, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Correction de l'erreur "undefined method visites()" vue dans le terminal
     */
    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class, 'agent_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id')->withDefault([
            'nom' => 'Indépendant',
            'etage' => 'N/A',
            'bureau_nom' => 'Non localisé'
        ]);
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class, 'agent_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS
    |--------------------------------------------------------------------------
    */

    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->photo && Storage::disk('public')->exists($this->photo)) {
                    return asset('storage/' . $this->photo);
                }
                return "https://ui-avatars.com/api/?name=" . urlencode($this->nom_complet) . "&background=2d8a42&color=fff";
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIQUE MÉTIER
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie la disponibilité selon les règles de la FCPB.
     */
    public function estDansLesHeuresDeTravail(): bool
    {
        $maintenant = Carbon::now();
        $heure = $maintenant->format('H:i');

        // 1. Personne n'est au travail les samedis et dimanches [cite: 2026-02-09]
        if ($maintenant->isWeekend()) {
            return false;
        }

        // 2. On ne peut pas prendre de rendez-vous entre 16h00 et 8h00 [cite: 2026-02-09]
        if ($heure < '08:00' || $heure >= '16:00') {
            return false;
        }

        // 3. On ne peut pas prendre de rendez-vous entre 12h30 et 13h30 [cite: 2026-02-09]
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