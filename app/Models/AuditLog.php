<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 
        'action', 
        'table_name', 
        'record_id', 
        'old_values', 
        'new_values', 
        'ip_address', 
        'user_agent'
    ];

    protected $casts = [
        'old_values' => 'json',
        'new_values' => 'json',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        // Relation sécurisée avec l'utilisateur (Agent FCPB)
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Système'
        ]);
    }
}