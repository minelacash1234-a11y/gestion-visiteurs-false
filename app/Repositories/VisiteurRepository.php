<?php

namespace App\Repositories;

use App\Models\Visiteur;

class VisiteurRepository
{
    public function tous()
    {
        return Visiteur::orderBy('nom')->get();
    }

    public function creer(array $donnees): Visiteur
    {
        return Visiteur::create($donnees);
    }

    public function trouver(int $id): Visiteur
    {
        return Visiteur::findOrFail($id);
    }
}
