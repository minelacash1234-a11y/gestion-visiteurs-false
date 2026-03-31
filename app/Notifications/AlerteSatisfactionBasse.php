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

    public $visite;
    public $evaluation;

    /**
     * Create a new notification instance.
     */
    public function __construct(Visite $visite, Evaluation $evaluation)
    {
        // On charge les relations nécessaires pour éviter les requêtes SQL répétitives
        $this->visite = $visite->load(['visiteur', 'agent']);
        $this->evaluation = $evaluation;
    }

    /**
     * Canaux d'envoi.
     */
    public function via(object $notifiable): array
    {
        // 1. Si on envoie à un email pur (agent sans compte), canal 'mail' uniquement.
        // 2. Si on envoie à un User (Admin), canal 'mail' et 'database'.
        $estUnEmailPur = is_string($notifiable->routes['mail'] ?? null);
        
        return $estUnEmailPur ? ['mail'] : ['mail', 'database'];
    }

    /**
     * Représentation de l'e-mail.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $note = $this->evaluation->satisfaction_globale;
        $estCritique = $note <= 2;
        
        $sujet = $estCritique 
            ? "⚠️ ALERTE QUALITÉ FCPB : Note de $note/5 reçue" 
            : "⭐ FCPB : Nouvelle évaluation de satisfaction ($note/5)";

        return (new MailMessage)
            ->subject($sujet)
            ->view('Gestion.notifications.evaluation', [
                'visite'       => $this->visite,
                'evaluation'   => $this->evaluation,
                'notifiable'   => $notifiable,
                'estCritique'  => $estCritique,
                'couleur_fcpb' => '#2d8a42', // Vert FCPB
                'logo_path'    => public_path('img/logo-fcpb.png') // Chemin direct vers le logo
            ]);
    }

    /**
     * Stockage en base de données (pour la cloche de notification des Admins).
     */
    public function toArray(object $notifiable): array
    {
        // Sécurisation du nom de l'agent (priorité au répertoire, puis au texte saisi)
        $agentNom = $this->visite->agent->nom_complet 
                    ?? $this->visite->agent_visite 
                    ?? 'Agent FCPB';

        $visiteurNom = $this->visite->visiteur->nom ?? 'Un visiteur';
        $note = $this->evaluation->satisfaction_globale;

        return [
            'titre'         => $note <= 2 ? '⚠️ Alerte Performance' : '✅ Nouvel Avis Client',
            'message'       => "L'agent " . $agentNom . " a reçu une note de " . $note . "/5.",
            'visiteur'      => $visiteurNom,
            'note'          => $note,
            'evaluation_id' => $this->evaluation->id,
            'url'           => route('evaluations.index'),
            'type'          => $note <= 2 ? 'danger' : 'success'
        ];
    }
}