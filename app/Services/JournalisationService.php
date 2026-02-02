<?php

namespace App\Services;

use App\Models\JournalAction;

class JournalisationService
{
    public static function enregistrer(string $action, string $module): void
    {
        JournalAction::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'module' => $module,
            'adresse_ip' => request()->ip()
        ]);
    }
}
