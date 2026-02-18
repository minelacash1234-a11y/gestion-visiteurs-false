<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Direction extends Model
{
    use HasFactory;

    protected $fillable = [
        'entite_id', 
        'nom', 
        'chef_direction_nom', 
        'chef_direction_email', 
        'chef_direction_telephone', 
        'bureau_nom', 
        'etage'
    ];

    /**
     * Une Direction appartient à une Entité.
     */
    public function entite()
    {
        return $this->belongsTo(Entite::class);
    }

    /**
     * Une Direction possède plusieurs Services.
     */
    public function services()
    {
        return $this->hasMany(Service::class);
    }
}