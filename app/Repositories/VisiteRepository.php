<?php

namespace App\Repositories;

use App\Models\Visite;

class VisiteRepository
{
    public function visitesDuJour()
    {
        return Visite::whereDate('date_visite', today())->get();
    }

    public function creer(array $donnees): Visite
    {
        return Visite::create($donnees);
    }
}
