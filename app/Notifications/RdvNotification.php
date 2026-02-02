<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\RendezVous;

class RdvNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $rdv;
    protected $type;

    public function __construct(RendezVous $rdv, $type)
    {
        $this->rdv = $rdv;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $date = \Carbon\Carbon::parse($this->rdv->date_heure)->format('d/m/Y à H:i');
        
        if ($this->type === 'visiteur') {
            return (new MailMessage)
                ->subject('Confirmation de RDV - FCPB')
                ->line('Votre rendez-vous est confirmé pour le ' . $date)
                ->line('Code de référence : ' . $this->rdv->code_rdv)
                ->action('Voir mes accès', url('/'))
                ->line('Merci de présenter ce code à l\'accueil.');
        }

        return (new MailMessage)
            ->subject('Nouveau RDV assigné : ' . $this->rdv->visiteur->nom)
            ->line('Un rendez-vous est prévu avec ' . $this->rdv->visiteur->nom)
            ->line('Heure : ' . $date)
            ->line('Objet : ' . $this->rdv->objet)
            ->action('Ouvrir le tableau de bord', route('rendez_vous.index'));
    }

    public function toArray($notifiable)
    {
        return [
            'message' => "RDV {$this->rdv->code_rdv} avec {$this->rdv->visiteur->nom}",
            'rdv_id' => $this->rdv->id
        ];
    }
}