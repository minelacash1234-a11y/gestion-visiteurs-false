<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class ReservationConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * L'instance de la réservation.
     */
    public $reservation;

    /**
     * Create a new message instance.
     */
    public function __construct(Reservation $reservation)
    {
        // On charge les relations pour éviter les erreurs dans le mail
        $this->reservation = $reservation->load(['salle', 'createur']);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmation de Réservation : ' . $this->reservation->salle->nom,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            // Utilisation du nom de fichier exact configuré [cite: 2026-02-09]
            view: 'rendez_vous_notification', 
            with: [
                'titre'     => $this->reservation->titre,
                'salle'     => $this->reservation->salle->nom,
                'batiment'  => $this->reservation->salle->batiment,
                'etage'     => $this->reservation->salle->etage == 0 ? 'RDC' : $this->reservation->salle->etage . 'e étage',
                'date'      => $this->reservation->date_reservation->format('d/m/Y'),
                'debut'     => Carbon::parse($this->reservation->heure_debut)->format('H:i'),
                'fin'       => Carbon::parse($this->reservation->heure_fin)->format('H:i'),
                'demandeur' => $this->reservation->createur->name ?? 'Agent Système',
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}