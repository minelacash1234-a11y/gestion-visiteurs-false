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
// IMPORT CRUCIAL POUR NE PAS BLOQUER LE NAVIGATEUR
use Illuminate\Contracts\Queue\ShouldQueue;

class NotificationRendezVous extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $rdv;
    public $urlConfirmer;
    public $urlRefuser;
    public $urlReprogrammer;

    /**
     * Crée une nouvelle instance de message.
     */
    public function __construct(RendezVous $rdv, $urls = [])
    {
        // Chargement des relations pour la sérialisation sécurisée en queue
        $this->rdv = $rdv->loadMissing(['visiteur', 'agent']);
        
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
     * Définit l'enveloppe du message.
     */
    public function envelope(): Envelope
    {
        $nomVisiteur = 'Un visiteur';
        if ($this->rdv->visiteur) {
            $nomVisiteur = strtoupper($this->rdv->visiteur->nom) . ' ' . $this->rdv->visiteur->prenom;
        }

        $priorite = $this->rdv->priorite ?? 'Normale';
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
            view: 'emails.rendez_vous_notification', 
            with: [
                'rdv'             => $this->rdv,
                'urlConfirmer'    => $this->urlConfirmer,
                'urlRefuser'      => $this->urlRefuser, 
                'urlReprogrammer' => $this->urlReprogrammer,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}