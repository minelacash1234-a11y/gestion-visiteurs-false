<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entite extends Model
{
    use HasFactory;

    /**
     * Force le nom de la table car Laravel cherche par défaut "entities"
     * Cela corrige l'erreur SQLSTATE[42S02] Table not found [cite: 2026-02-17]
     */
    protected $table = 'entites'; 

    /**
     * Liste des champs que l'on peut remplir via Entite::create()
     * Fusion des champs : nom, adresse (vu dans ton code) et code.
     */
    protected $fillable = ['nom', 'adresse', 'code'];

    /**
     * Relation : Une entité possède plusieurs directions
     */
    public function directions()
    {
        return $this->hasMany(Direction::class, 'entite_id');
    }
}