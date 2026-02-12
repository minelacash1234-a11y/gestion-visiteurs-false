<?php

namespace App\Observers;

use App\Models\Audit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditObserver
{
    /**
     * Gère l'événement "créé".
     */
    public function created($model): void
    {
        $this->logEvent($model, 'CRÉATION');
    }

    /**
     * Gère l'événement "mis à jour".
     */
    public function updated($model): void
    {
        // On récupère uniquement les champs qui ont réellement changé
        $oldValues = array_intersect_key($model->getOriginal(), $model->getDirty());
        $newValues = $model->getDirty();

        // On n'enregistre que s'il y a un changement réel (hors date de mise à jour)
        if (!empty($newValues)) {
            $this->logEvent($model, 'MODIFICATION', $oldValues, $newValues);
        }
    }

    /**
     * Gère l'événement "supprimé".
     */
    public function deleted($model): void
    {
        $this->logEvent($model, 'SUPPRESSION', $model->getAttributes());
    }

    /**
     * Centralise l'enregistrement dans la table Audit.
     */
    protected function logEvent($model, string $event, ?array $old = null, ?array $new = null): void
    {
        Audit::create([
            'user_id'        => Auth::id(), // ID de l'utilisateur connecté (Admin/Agent)
            'event'          => $event,
            'auditable_type' => get_class($model),
            'auditable_id'   => $model->id,
            'old_values'     => $old,
            'new_values'     => $new ?? ($event !== 'SUPPRESSION' ? $model->getAttributes() : null),
            'ip_address'     => Request::ip(),
            'user_agent'     => Request::userAgent(),
        ]);
    }
}