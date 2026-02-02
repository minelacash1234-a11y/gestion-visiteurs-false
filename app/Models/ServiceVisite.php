<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceVisite extends Model
{
    use HasFactory;

    protected $table = 'service_visites';

    protected $fillable = ['libelle'];

    public function visites()
    {
        return $this->hasMany(Visite::class);
    }
}
