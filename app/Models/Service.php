<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // CORRECTION : Importation indispensable pour PHPStan

class Service extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'direction_id', 
        'agent_id', // ID du responsable (Chef de Service)
        'nom', 
        'salle_id', 
    ];

    /*
    |--------------------------------------------------------------------------
    | SYSTÈME D'AUDIT (JOURNALISATION AUTOMATIQUE)
    |--------------------------------------------------------------------------
    */

    /**
     * Boot du modèle pour capturer les événements de création et modification.
     */
    protected static function booted()
    {
        // Capture lors de la création d'un service
        static::created(function ($service) {
            self::logToAudit('CRÉATION', "Nouveau service créé : {$service->nom}");
        });

        // Capture lors de la modification d'un service
        static::updated(function ($service) {
            $changes = $service->getChanges();
            unset($changes['updated_at']); // On ignore la date de mise à jour technique
            
            if (!empty($changes)) {
                $details = "Service '{$service->nom}' modifié. Champs : " . implode(', ', array_keys($changes));
                self::logToAudit('MODIFICATION', $details);
            }
        });

        // Capture lors de la suppression
        static::deleted(function ($service) {
            self::logToAudit('SUPPRESSION', "Service supprimé : {$service->nom}");
        });
    }

    /**
     * Méthode interne pour insérer dans la table audit_logs.
     */
    protected static function logToAudit($action, $details)
    {
        // Utilisation de la façade DB importée (règle l'erreur PHPStan)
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

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'agent_id');
    }

    public function agents(): HasMany
    {
        return $this->hasMany(Agent::class, 'service_id');
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSEURS (LOGIQUE MÉTIER & CHARTE FCPB)
    |--------------------------------------------------------------------------
    */

    public function getResponsableAttribute(): string
    {
        return $this->agent ? $this->agent->nom_complet : 'Aucun responsable défini';
    }

    public function getLocalisationAttribute(): string
    {
        $salle = $this->salle ?? ($this->agent ? $this->agent->salle : null);

        if ($salle) {
            $etage = $salle->etage;
            
            if ($etage === 0 || strtolower((string)$etage) === 'rdc') {
                $etageLabel = 'RDC';
            } else {
                $suffixe = ($etage == 1) ? 'er' : 'e';
                $etageLabel = "{$etage}{$suffixe} étage";
            }
                
            return "{$salle->nom} ({$etageLabel})";
        }
        
        return 'Localisation non définie';
    }

    /**
     * Statut des horaires FCPB.
     * Fermé : 12h30-13h30, 16h00-08h00 et Samedi/Dimanche.
     */
    public function getEstOuvertAttribute(): bool
    {
        $now = now();
        $heure = $now->format('H:i');
        
        // Personne n'est au travail les samedis et dimanches
        if ($now->isWeekend()) {
            return false;
        }

        // Pause déjeuner entre 12h30 et 13h30
        if ($heure >= '12:30' && $heure <= '13:30') {
            return false;
        }

        // Fin de journée à 16h00 jusqu'à 08h00 le lendemain
        if ($heure >= '16:00' || $heure < '08:00') {
            return false;
        }

        return true;
    }
}