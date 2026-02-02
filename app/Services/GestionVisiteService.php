<?php

namespace App\Services;

use App\Repositories\VisiteRepository;

class GestionVisiteService
{
    protected $visiteRepository;

    public function __construct(VisiteRepository $visiteRepository)
    {
        $this->visiteRepository = $visiteRepository;
    }

    public function enregistrerEntree(array $donnees)
    {
        return $this->visiteRepository->creer([
            'date_visite' => today(),
            'heure_entree' => now()->format('H:i:s'),
            'motif' => $donnees['motif'],
            'visiteur_id' => $donnees['visiteur_id'],
            'service_visite_id' => $donnees['service_visite_id'],
            'agent_id' => auth()->id()
        ]);
    }

    public function enregistrerSortie($visite)
    {
        $visite->update([
            'heure_sortie' => now()->format('H:i:s')
        ]);
    }
}
