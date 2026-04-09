<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Agent extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'matricule',
        'name', 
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
        // 'is_occupied' a été supprimé car absent de la base de données
    ];

    protected $casts = [
        'disponible'  => 'boolean',
        'service_id'  => 'integer',
        'salle_id'    => 'integer',
        'user_id'     => 'integer',
    ];

    /**
     * Boot : Gestion automatique du matricule et du Journal d'Audit
     */
    protected static function boot()
    {
        parent::boot();

        // 1. GÉNÉRATION DU MATRICULE FCPB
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

        // 2. JOURNAL D'AUDIT
        static::created(function ($agent) {
            self::logAction('CRÉATION', "Nouvel agent créé : {$agent->name} ({$agent->matricule})");
        });

        static::updated(function ($agent) {
            $changes = array_keys($agent->getChanges());
            if (!empty($changes)) {
                // On retire 'is_occupied' de la liste des champs ignorés puisqu'il n'existe plus
                $ignoredFields = ['updated_at'];
                $realChanges = array_diff($changes, $ignoredFields);

                if (!empty($realChanges)) {
                    self::logAction('MODIFICATION', "Agent {$agent->matricule} modifié. Champs : " . implode(', ', $realChanges));
                }
            }
        });

        static::deleted(function ($agent) {
            self::logAction('SUPPRESSION', "Agent supprimé : {$agent->name} ({$agent->matricule})");
        });
    }

    protected static function logAction($action, $details)
    {
        DB::table('audit_logs')->insert([
            'user_id'    => Auth::id(),
            'action'     => $action,
            'details'    => $details,
            'ip_address' => request()->ip() ?? '127.0.0.1',
            'user_agent' => request()->userAgent() ?? 'System',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /* RELATIONS */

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

    /* ACCESSEURS */

    protected function photoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->photo && Storage::disk('public')->exists($this->photo)) {
                    return asset('storage/' . $this->photo);
                }
                return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . "&background=2d8a42&color=fff";
            }
        );
    }

    /* LOGIQUE MÉTIER FCPB */

    public function estDansLesHeuresDeTravail(): bool
    {
        $maintenant = Carbon::now();
        $heure = $maintenant->format('H:i');

        if ($maintenant->isWeekend()) {
            return false;
        }

        if ($heure < '08:00' || $heure >= '16:00') {
            return false;
        }

        if ($heure >= '12:30' && $heure <= '13:30') {
            return false;
        }

        return true;
    }

    public function peutRecevoirVisiteur(): bool
    {
        // Correction : On utilise uniquement 'disponible' car 'is_occupied' n'existe pas
        return $this->statut === 'Actif' 
               && $this->disponible 
               && $this->estDansLesHeuresDeTravail();
    }
}