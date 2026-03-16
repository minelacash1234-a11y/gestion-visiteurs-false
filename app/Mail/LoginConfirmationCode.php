<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class LoginConfirmationCode extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Le code de confirmation à 6 chiffres.
     * @var string
     */
    public $code;

    /**
     * Crée une nouvelle instance de message.
     */
    public function __construct(string $code)
    {
        $this->code = $code;
    }

    /**
     * Définit l'enveloppe du message (Expéditeur et Objet).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('noreply@fcpb.bf', 'FCPB - Sécurité'),
            subject: '🔐 Code de confirmation - Système de Gestion des Visiteurs',
        );
    }

    /**
     * Définit le contenu du message (Vue et Données).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.login_code',
            with: [
                'code' => $this->code,
                'expiresAt' => 15, // On passe la durée de validité à la vue
            ],
        );
    }

    /**
     * Définit les pièces jointes (Optionnel).
     */
    public function attachments(): array
    {
        return [];
    }
}