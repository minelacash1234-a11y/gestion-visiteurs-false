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

class NotificationRendezVous extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Propriétés publiques accessibles dans la vue Blade.
     */
    public $rdv;
    public $urlConfirmer;
    public $urlRefuser;

    /**
     * Crée une nouvelle instance de message.
     */
    public function __construct(RendezVous $rdv, $urlConfirmer = null, $urlRefuser = null)
    {
        // 1. On rafraîchit l'objet pour être SÛR d'avoir la date du 12 février (et pas celle du jour)
        // 2. On charge les relations nécessaires
        $this->rdv = $rdv->refresh()->loadMissing(['visiteur', 'agent']);
        
        // 3. Génération des URLs de décision
        // Note: l'ID est passé pour correspondre à votre route rendez-vous/decision/{id}/{statut}
        $this->urlConfirmer = $urlConfirmer ?? route('rendez_vous.updateStatut', ['id' => $rdv->id, 'statut' => 'confirme']);
        $this->urlRefuser = $urlRefuser ?? route('rendez_vous.updateStatut', ['id' => $rdv->id, 'statut' => 'refuse']);
    }

    /**
     * Définit l'enveloppe du message (Sujet, Expéditeur).
     */
    public function envelope(): Envelope
    {
        $nomVisiteur = 'Un nouveau visiteur';
        if ($this->rdv->visiteur) {
            $nomVisiteur = strtoupper($this->rdv->visiteur->nom) . ' ' . $this->rdv->visiteur->prenom;
        }

        $priorite = $this->rdv->priorite ?? 'Normale';
        $emoji = in_array($priorite, ['Urgente', 'Très urgente']) ? '🚨' : '📅';

        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: "{$emoji} Demande de visite : {$nomVisiteur} ({$priorite})",
        );
    }

    /**
     * Définit le contenu du message.
     */
    public function content(): Content
    {
        return new Content(
            // Correspond au nom de fichier : rendez_vous_notification.blade.php
            view: 'emails.rendez_vous_notification', 
            with: [
                'rdv' => $this->rdv,
                'urlConfirmer' => $this->urlConfirmer,
                'urlRefuser'   => $this->urlRefuser, 
            ],
        );
    }

    /**
     * Pièces jointes
     */
    public function attachments(): array
    {
        return [];
    }
}