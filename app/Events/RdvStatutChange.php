<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RdvStatutChange implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $rdvId;
    public $nouveauStatut;

    /**
     * @param int $rdvId
     * @param string $nouveauStatut
     */
    public function __construct($rdvId, $nouveauStatut)
    {
        $this->rdvId = $rdvId;
        $this->nouveauStatut = $nouveauStatut;
    }

    /**
     * Canal de diffusion (Public pour l'accueil)
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('rendez-vous-updates'),
        ];
    }

    /**
     * Nom de l'événement côté Frontend
     */
    public function broadcastAs(): string
    {
        return 'statut.changed'; // Changé en 'changed' pour plus de clarté sémantique
    }

    /**
     * Données envoyées au JavaScript
     */
    public function broadcastWith(): array
    {
        return [
            'id'      => $this->rdvId,
            'statut'  => $this->nouveauStatut,
            'message' => "Mise à jour : Le rendez-vous est désormais " . ucfirst($this->nouveauStatut) . ".",
            'time'    => now()->format('H:i')
        ];
    }
}