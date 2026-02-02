<?php

namespace App\Notifications;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RdvConfirmeNotification extends Notification
{
    use Queueable;

    protected $rdv;

    public function __construct(RendezVous $rdv)
    {
        $this->rdv = $rdv;
    }

    public function via($notifiable): array
    {
        // Envoi par Email et stockage en base de données
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Confirmation de votre rendez-vous - ' . config('app.name'))
            ->greeting('Bonjour ' . $this->rdv->visiteur->prenom . ',')
            ->line('Votre rendez-vous a été programmé avec succès.')
            ->line('**Détails du rendez-vous :**')
            ->line('• Objet : ' . $this->rdv->objet)
            ->line('• Date : ' . $this->rdv->date_rendez_vous->format('d/m/Y'))
            ->line('• Heure : ' . $this->rdv->heure_debut)
            ->line('• Hôte : ' . ($this->rdv->hote->name ?? 'Service Accueil'))
            ->line('• Lieu : ' . $this->rdv->site . ' (Bâtiment ' . $this->rdv->batiment . ')')
            ->action('Télécharger mon Badge QR', url('/rdv/badge/' . $this->rdv->qr_code_token))
            ->line('Merci de vous présenter 5 minutes avant l\'heure prévue muni d\'une pièce d\'identité.');
    }

    public function toArray($notifiable): array
    {
        return [
            'rdv_id' => $this->rdv->id,
            'message' => 'Rendez-vous confirmé pour le ' . $this->rdv->date_rendez_vous->format('d/m/Y'),
            'type' => 'confirmation'
        ];
    }
}