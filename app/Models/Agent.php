<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Notifications\Notifiable; // <--- CRUCIAL pour les mails
use Carbon\Carbon;

class Agent extends Model
{
    use HasFactory, Notifiable; // <--- AJOUTÉ : Permet l'envoi de $agent->notify()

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
     * Boot : Gestion automatique du matricule FCPB (FCPB-YY-XXX)
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($agent) {
            if (empty($agent->matricule)) {
                $annee = date('y'); 
                $dernierAgent = self::where('matricule', 'LIKE', "FCPB-$annee-%")
                                    ->orderByRaw('CAST(SUBSTRING_INDEX(matricule, "-", -1) AS UNSIGNED) DESC')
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

    public function direction(): HasOneThrough
    {
        return $this->hasOneThrough(
            Direction::class, 
            Service::class, 
            'id',           // Clé étrangère sur services
            'id',           // Clé étrangère sur directions
            'service_id',   // Clé locale sur agents
            'direction_id'  // Clé locale sur services
        );
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id')->withDefault([
            'nom' => 'Non affecté',
            'etage' => '0'
        ]);
    }

    public function visites(): HasMany
    {
        return $this->hasMany(Visite::class, 'agent_id');
    }

    // AJOUT : Pour lier les évaluations directement à l'agent
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'agent_id');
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
    | ACCESSEURS (Compatibilité & Photo)
    |--------------------------------------------------------------------------
    */

    /**
     * Alias pour nom_complet
     */
    protected function nom(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->nom_complet,
        );
    }

    /**
     * Génération de l'URL de la photo (Vert FCPB par défaut)
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->photo && Storage::disk('public')->exists($this->photo)) {
                    return asset('storage/' . $this->photo);
                }
                // Utilisation du vert #2d8a42 pour l'avatar par défaut
                return "https://ui-avatars.com/api/?name=" . urlencode($this->nom_complet) . "&background=2d8a42&color=fff";
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIQUE MÉTIER FCPB (08h-16h / Pause : 12h30-13h30 / Week-end fermé)
    |--------------------------------------------------------------------------
    */

    public function estDansLesHeuresDeTravail(): bool
    {
        $maintenant = Carbon::now();
        $heure = $maintenant->format('H:i');

        // Samedi et Dimanche : Personne n'est au travail
        if ($maintenant->isWeekend()) {
            return false;
        }

        // Matin avant 08:00 ou Soir après 16:00 : Fermé
        if ($heure < '08:00' || $heure >= '16:00') {
            return false;
        }

        // Pause déjeuner : 12:30 à 13:30 : Fermé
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