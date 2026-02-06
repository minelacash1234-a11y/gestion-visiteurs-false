<?php

namespace App\Notifications;

use App\Models\Visite;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VisiteurArriveNotification extends Notification
{
    use Queueable;

    protected $visite;

    /**
     * On utilise l'objet Visite car c'est lui qui contient 
     * le badge et l'heure d'entrée réelle.
     */
    public function __construct(Visite $visite)
    {
        $this->visite = $visite;
    }

    /**
     * Envoi via email et stockage en base de données pour le centre de notifications.
     */
    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Construction de l'email (Version FCPB Premium)
     */
    public function toMail($notifiable): MailMessage
    {
        $visiteur = $this->visite->visiteur;
        $agent = $this->visite->agent; // L'agent recevant la visite
        
        // Calcul du retard si lié à un RDV
        $retardText = "";
        if ($this->visite->rendezVous && $this->visite->rendezVous->heure_debut) {
            $debutPrevu = \Carbon\Carbon::parse($this->visite->rendezVous->heure_debut);
            $arriveeReelle = \Carbon\Carbon::parse($this->visite->heure_entree);
            
            if ($arriveeReelle->gt($debutPrevu)) {
                $minutes = $arriveeReelle->diffInMinutes($debutPrevu);
                $retardText = " (Retard détecté : {$minutes} min)";
            }
        }

        return (new MailMessage)
            ->subject('🔔 Alerte : Votre visiteur est arrivé à l\'accueil')
            ->greeting('Bonjour ' . $agent->nom_complet . ',')
            ->line('Nous vous informons que votre visiteur est arrivé et a été enregistré.')
            ->line('**Détails de la visite :**')
            ->line('• **Visiteur :** ' . $visiteur->nom . ' ' . $visiteur->prenom . $retardText)
            ->line('• **Organisation :** ' . ($visiteur->organisation ?? 'N/A'))
            ->line('• **Motif :** ' . $this->visite->motif)
            ->line('• **Badge assigné :** #' . $this->visite->numero_badge)
            ->action('Gérer la visite', url('/administration/visites/' . $this->visite->id))
            ->line('Le visiteur est en route vers votre bureau : **' . ($this->visite->salle->nom ?? 'Accueil') . '**.')
            ->salutation('Cordialement, le Service d\'Accueil FCPB');
    }

    /**
     * Stockage dans la table 'notifications' pour l'affichage en temps réel sur le dashboard.
     */
    public function toArray($notifiable): array
    {
        return [
            'visite_id'    => $this->visite->id,
            'visiteur_nom' => $this->visite->visiteur->nom . ' ' . $this->visite->visiteur->prenom,
            'motif'        => $this->visite->motif,
            'badge'        => $this->visite->numero_badge,
            'type'         => 'presence_visiteur',
            'message'      => 'Votre visiteur ' . $this->visite->visiteur->nom . ' est arrivé.',
            'icon'         => 'bi-person-check-fill',
            'color'        => 'success'
        ];
    }
}