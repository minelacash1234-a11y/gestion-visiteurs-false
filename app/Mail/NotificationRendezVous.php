<?php

namespace App\Mail;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class NotificationRendezVous extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * L'instance du rendez-vous.
     */
    public $rdv;

    /**
     * Crée une nouvelle instance de message.
     */
    public function __construct(RendezVous $rdv)
    {
        // On s'assure que le visiteur est chargé pour éviter des erreurs
        $this->rdv = $rdv->relationLoaded('visiteur') ? $rdv : $rdv->load('visiteur');
    }

    /**
     * Définit l'enveloppe du message.
     */
    public function envelope(): Envelope
    {
        $nomVisiteur = $this->rdv->visiteur 
            ? strtoupper($this->rdv->visiteur->nom) . ' ' . ucfirst($this->rdv->visiteur->prenom)
            : 'Un nouveau visiteur';

        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: '📌 Demande de visite : ' . $nomVisiteur . ' (' . $this->rdv->priorite . ')',
        );
    }

    /**
     * Définit le contenu du message.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.rendez_vous_notification',
            with: [
                'rdv' => $this->rdv,
                // Utilisation de routes signées pour la sécurité (expirent après 24h)
                'urlAccepter' => URL::temporarySignedRoute(
                    'rendez_vous.updateStatut', 
                    now()->addDays(1), 
                    ['id' => $this->rdv->id, 'statut' => 'confirme']
                ),
                'urlRefuser' => URL::temporarySignedRoute(
                    'rendez_vous.updateStatut', 
                    now()->addDays(1), 
                    ['id' => $this->rdv->id, 'statut' => 'refuse']
                ),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}