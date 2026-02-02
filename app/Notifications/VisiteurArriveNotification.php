<?php

namespace App\Notifications;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VisiteurArriveNotification extends Notification
{
    use Queueable;

    protected $rdv;

    public function __construct(RendezVous $rdv)
    {
        $this->rdv = $rdv;
    }

    public function via($notifiable): array
    {
        // Envoi par Email et alerte interne (database)
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $retard = $this->rdv->retard_minutes;
        $status_text = $retard > 0 ? " (avec un retard de $retard min)" : "";

        return (new MailMessage)
            ->subject('Alerte : Votre visiteur est arrivé !')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Votre visiteur **' . $this->rdv->visiteur->nom_complet . '** vient de se présenter à l\'accueil' . $status_text . '.')
            ->line('**Informations :**')
            ->line('• Entreprise : ' . ($this->rdv->visiteur->organisation ?? 'Particulier'))
            ->line('• Objet : ' . $this->rdv->objet)
            ->line('• Badge attribué : ' . $this->rdv->badge_numero)
            ->action('Voir les détails', url('/rendez_vous/' . $this->rdv->id))
            ->line('Le visiteur patiente actuellement dans la zone d\'attente.');
    }

    public function toArray($notifiable): array
    {
        return [
            'visiteur_nom' => $this->rdv->visiteur->nom_complet,
            'rdv_id' => $this->rdv->id,
            'type' => 'presence_visiteur',
            'icon' => 'bi-person-check-fill'
        ];
    }
}