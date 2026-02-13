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

    /**
     * Les propriétés publiques sont automatiquement disponibles dans la vue.
     */
    public $agent;
    public $password;

    /**
     * Create a new message instance.
     * * @param Agent $agent L'objet agent créé
     * @param string $password Le mot de passe temporaire généré
     */
    public function __construct(Agent $agent, string $password)
    {
        $this->agent = $agent;
        $this->password = $password;
    }

    /**
     * Configuration de l'enveloppe (Sujet et Expéditeur).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('accueil@fcpb.bf', 'Service Accueil FCPB'),
            subject: 'Bienvenue sur la plateforme de Gestion des Visiteurs - FCPB',
        );
    }

    /**
     * Définition du contenu.
     */
    public function content(): Content
    {
        return new Content(
            // Note : J'ai utilisé 'emails.welcome_agent' pour correspondre au fichier blade créé précédemment
            view: 'emails.welcome_agent', 
            with: [
                'agentName' => $this->agent->nom_complet,
                'matricule' => $this->agent->matricule,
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