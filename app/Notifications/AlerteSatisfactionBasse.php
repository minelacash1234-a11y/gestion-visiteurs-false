<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Visite;
use App\Models\Evaluation;

class AlerteSatisfactionBasse extends Notification
{
    use Queueable;

    protected $visite;
    protected $evaluation;

    /**
     * Create a new notification instance.
     */
    public function __construct(Visite $visite, Evaluation $evaluation)
    {
        $this->visite = $visite;
        $this->evaluation = $evaluation;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Envoi par Email et stockage en Base de données (pour la cloche de notification)
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('evaluations.index');

        return (new MailMessage)
            ->subject('⚠️ ALERTE : Satisfaction Visiteur Insuffisante')
            ->greeting('Bonjour ' . $notifiable->name . ',')
            ->line('Une nouvelle évaluation vient d\'être enregistrée avec une note très basse.')
            ->line('**Détails de l\'alerte :**')
            ->line('• Visiteur : ' . ($this->visite->visiteur->nom_complet ?? 'Inconnu'))
            ->line('• Agent visité : ' . ($this->visite->agent_visite ?? 'N/A'))
            ->line('• Note globale : ' . $this->evaluation->satisfaction_globale . '/5')
            ->line('• Commentaire : ' . ($this->evaluation->commentaire ?: 'Aucun commentaire laissé.'))
            ->action('Consulter toutes les évaluations', $url)
            ->line('Nous vous recommandons d\'analyser ce retour pour améliorer la qualité de l\'accueil.')
            ->error(); // Colore le bouton en rouge pour marquer l'urgence
    }

    /**
     * Get the array representation of the notification (Stocké en base de données).
     */
    public function toArray(object $notifiable): array
    {
        return [
            'titre' => 'Satisfaction Basse (' . $this->evaluation->satisfaction_globale . '/5)',
            'visiteur' => $this->visite->visiteur->nom_complet ?? 'Inconnu',
            'agent' => $this->visite->agent_visite ?? 'N/A',
            'note' => $this->evaluation->satisfaction_globale,
            'evaluation_id' => $this->evaluation->id,
            'message' => 'Le visiteur a exprimé une insatisfaction.'
        ];
    }
}