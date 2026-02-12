<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class VigilanceNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Les détails de la notification.
     * @var array
     */
    public $details;

    /**
     * Crée une nouvelle instance de message.
     *
     * @param array $details Doit contenir : sujet, message, nature, zone
     */
    public function __construct(array $details)
    {
        $this->details = $details;
    }

    /**
     * Définit l'enveloppe du message (Expéditeur et Sujet).
     */
    public function envelope(): Envelope
    {
        // On adapte le préfixe selon la 'nature' (aligné avec le contrôleur)
        // Les types correspondent aux valeurs du formulaire de diffusion
        $prefix = match($this->details['nature'] ?? 'default') {
            'travaux'         => '🚧 [TRAVAUX]',
            'danger_modere'   => '⚠️ [VIGILANCE]',
            'maintenance'     => '🛠️ [MAINTENANCE]',
            'exercice'        => '🔔 [EXERCICE]',
            default           => '📢 [INFO SÉCURITÉ]',
        };

        return new Envelope(
            from: new Address(config('mail.from.address'), 'FCPB Sécurité Système'),
            subject: $prefix . ' ' . $this->details['sujet'],
        );
    }

    /**
     * Définit le contenu du message (Vue et données).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.vigilance', // Assurez-vous que le fichier est dans resources/views/emails/vigilance.blade.php
            with: [
                'details' => $this->details,
                'date'    => now()->format('d/m/Y H:i'),
            ],
        );
    }

    /**
     * Pièces jointes.
     */
    public function attachments(): array
    {
        return [];
    }
}