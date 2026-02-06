<?php

namespace App\Mail;

use App\Models\Agent;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class WelcomeAgentMail extends Mailable
{
    use Queueable, SerializesModels;

    // On déclare la propriété publique pour qu'elle soit accessible dans la vue
    public $agent;
    public $password;

    /**
     * Create a new message instance.
     * @param Agent $agent L'objet agent créé
     * @param string $password Le mot de passe en clair (uniquement à la création)
     */
    public function __construct(Agent $agent, $password)
    {
        $this->agent = $agent;
        $this->password = $password;
    }

    /**
     * Configuration de l'enveloppe (Sujet et Expéditeur)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('accueil@fcpb.bf', 'Service Accueil FCPB'),
            subject: 'Bienvenue sur la plateforme Gestion Visiteurs FCPB',
        );
    }

    /**
     * Définition du contenu (Lien vers la vue Blade)
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome-agent', // Assurez-vous que ce fichier existe
        );
    }

    public function attachments(): array
    {
        return [];
    }
}