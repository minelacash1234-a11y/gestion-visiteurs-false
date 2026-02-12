<?php

namespace App\Mail;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class RdvReprogrammeParAgent extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * L'instance du rendez-vous.
     *
     * @var \App\Models\RendezVous
     */
    public $rdv;

    /**
     * Crée une nouvelle instance de message.
     */
    public function __construct(RendezVous $rdv)
    {
        // On injecte le modèle pour qu'il soit accessible dans la vue Blade
        $this->rdv = $rdv;
    }

    /**
     * Définit l'enveloppe du message (Sujet, Expéditeur, etc.)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "⏳ Reprogrammation : Visite de " . $this->rdv->visiteur->nom . " " . $this->rdv->visiteur->prenom,
        );
    }

    /**
     * Définit le contenu du message (Vue utilisée)
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.rdv_reprogramme_accueil',
        );
    }

    /**
     * Pièces jointes (si nécessaire).
     */
    public function attachments(): array
    {
        return [];
    }
}