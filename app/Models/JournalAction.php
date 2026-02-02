<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalAction extends Model
{
    protected $table = 'journaux_actions';

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'adresse_ip'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
