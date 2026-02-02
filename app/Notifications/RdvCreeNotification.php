<?php

namespace App\Notifications;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class RdvCreeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $rdv;

    public function __construct(RendezVous $rdv)
    {
        // On s'assure que les relations sont chargées pour éviter les erreurs en file d'attente
        $this->rdv = $rdv->load('visiteur');
    }

    /**
     * Définir les canaux d'envoi
     */
    public function via($notifiable): array
    {
        // On active 'mail' et 'database'
        return ['mail', 'database'];
    }

    /**
     * Structure du mail (Déjà configurée précédemment)
     */
    public function toMail($notifiable): MailMessage
    {
        $urlAccepter = URL::temporarySignedRoute(
            'rdv.decision', 
            now()->addDays(2), 
            ['rdv' => $this->rdv->id, 'decision' => 'accepte']
        );

        $urlRefuser = URL::temporarySignedRoute(
            'rdv.decision', 
            now()->addDays(2), 
            ['rdv' => $this->rdv->id, 'decision' => 'refuse']
        );

        $email = (new MailMessage)
            ->subject('🔔 Demande de visite : ' . strtoupper($this->rdv->visiteur->nom))
            ->greeting('Bonjour ' . $this->rdv->hote_nom . ',')
            ->line('Un visiteur souhaite vous rencontrer à l\'accueil.')
            ->line('**DÉTAILS DU VISITEUR :**')
            ->line('• **Nom :** ' . strtoupper($this->rdv->visiteur->nom) . ' ' . $this->rdv->visiteur->prenom)
            ->line('• **Objet :** ' . $this->rdv->objet)
            ->line('• **Heure prévue :** ' . substr($this->rdv->heure_debut, 0, 5))
            ->action('✅ ACCEPTER LA VISITE', $urlAccepter);

        if ($this->rdv->visiteur->photo) {
            $photoPath = storage_path('app/public/' . $this->rdv->visiteur->photo);
            if (file_exists($photoPath)) {
                $email->attach($photoPath, ['as' => 'visiteur.jpg', 'mime' => 'image/jpeg']);
            }
        }

        return $email
            ->line('Si vous n\'êtes pas disponible, cliquez sur le lien ci-dessous pour refuser :')
            ->line('[' . '❌ REFUSER LA VISITE' . '](' . $urlRefuser . ')') 
            ->line('Merci d\'utiliser le système de gestion des visiteurs FCPB.')
            ->salutation('Cordialement, Le Service d\'Accueil.');
    }

    /**
     * Données enregistrées en base de données pour la cloche de notification
     */
    public function toArray($notifiable): array
    {
        return [
            'rdv_id'       => $this->rdv->id,
            'visiteur_nom' => strtoupper($this->rdv->visiteur->nom) . ' ' . $this->rdv->visiteur->prenom,
            'objet'        => $this->rdv->objet,
            'heure_debut'  => $this->rdv->heure_debut,
            'message'      => 'Nouvelle demande de visite de ' . $this->rdv->visiteur->prenom,
            'type'         => 'demande_rdv'
        ];
    }
}