<?php

namespace App\Mail;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class NotificationRendezVous extends Mailable
{
    use Queueable, SerializesModels;

    public $rdv;
    public $urlConfirmer;
    public $urlRefuser;
    public $urlReprogrammer;

    /**
     * Crée une nouvelle instance de message.
     * * @param RendezVous $rdv
     * @param array $urls
     */
    public function __construct(RendezVous $rdv, $urls = [])
    {
        // 1. On charge les relations nécessaires pour éviter les erreurs dans la vue
        $this->rdv = $rdv->loadMissing(['visiteur', 'agent']);
        
        // 2. Attribution des URLs (Priorité au tableau passé, sinon génération signée)
        $this->urlConfirmer = $urls['urlConfirmer'] ?? URL::signedRoute('rendez_vous.updateStatut', [
            'id' => $rdv->id, 
            'statut' => 'confirme'
        ]);

        $this->urlRefuser = $urls['urlRefuser'] ?? URL::signedRoute('rendez_vous.formulaireRefus', [
            'id' => $rdv->id
        ]);

        $this->urlReprogrammer = $urls['urlReprogrammer'] ?? URL::signedRoute('rendez_vous.formulaireReprogrammation', [
            'id' => $rdv->id
        ]);
    }

    /**
     * Définit l'enveloppe du message (Expéditeur et Objet).
     */
    public function envelope(): Envelope
    {
        $nomVisiteur = $this->rdv->visiteur 
            ? strtoupper($this->rdv->visiteur->nom) . ' ' . $this->rdv->visiteur->prenom 
            : 'Un visiteur';

        $priorite = $this->rdv->priorite ?? 'Normale';
        
        // Emoji dynamique pour attirer l'attention de l'agent
        $emoji = in_array($priorite, ['Urgente', 'Très urgente']) ? '🚨' : '📅';

        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: "{$emoji} FCPB : Demande de visite de {$nomVisiteur} ({$priorite})",
        );
    }

    /**
     * Définit le contenu du message.
     */
    public function content(): Content
    {
        return new Content(
            // Correspond au fichier : resources/views/emails/rendez_vous_notification.blade.php
            view: 'emails.rendez_vous_notification', 
            with: [
                'rdv'             => $this->rdv,
                'urlConfirmer'    => $this->urlConfirmer,
                'urlRefuser'      => $this->urlRefuser, 
                'urlReprogrammer' => $this->urlReprogrammer,
            ],
        );
    }

    /**
     * Pièces jointes (Aucune par défaut).
     */
    public function attachments(): array
    {
        return [];
    }
}