<?php

namespace App\Mail;

use App\Models\RendezVous;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class DecisionAgentNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $rdv;
    public $decision;

    /**
     * @param RendezVous $rdv
     * @param string $decision ('confirme', 'annule', 'reprogramme', 'refuser')
     */
    public function __construct(RendezVous $rdv, string $decision)
    {
        // Chargement des relations pour éviter les erreurs dans la vue
        $this->rdv = $rdv->loadMissing(['visiteur', 'agent']);
        $this->decision = $decision;
    }

    /**
     * Définit le sujet du mail dynamiquement
     */
    public function envelope(): Envelope
    {
        // Normalisation pour le sujet du mail
        switch (strtolower($this->decision)) {
            case 'confirme':
            case 'confirmer':
                $statusText = 'ACCEPTÉE ✅';
                break;
            case 'reprogramme':
            case 'reprogrammer':
                $statusText = 'REPROGRAMMÉE ⏳';
                break;
            case 'annule':
            case 'annuler':
            case 'refuser':
            case 'refuse':
                $statusText = 'REFUSÉE ❌';
                break;
            default:
                $statusText = 'MISE À JOUR 📢';
        }
        
        // Récupération sécurisée du nom du visiteur
        $nomVisiteur = $this->rdv->visiteur 
            ? strtoupper($this->rdv->visiteur->nom) 
            : 'DEMANDE #' . $this->rdv->id;

        return new Envelope(
            subject: "📢 Décision Hôte : Visite {$statusText} - {$nomVisiteur}",
        );
    }

    /**
     * Définit la vue et injecte les variables formatées
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.decision_agent_admin',
            with: [
                'rdv' => $this->rdv,
                'decision' => $this->decision,
                'dateAction' => now()->format('d/m/Y H:i'),
                // Correction du nom de champ selon votre capture SQL (date_rendez_vous)
                'nouvelleDate' => $this->rdv->date_rendez_vous ? Carbon::parse($this->rdv->date_rendez_vous)->format('d/m/Y') : 'N/A',
                'nouvelleHeure' => $this->rdv->heure_debut ?? 'N/A',
                // On s'assure que le motif est passé (pour afficher RAS si vide dans la vue)
                'commentaire' => trim($this->rdv->motif ?? '') ?: 'RAS',
            ],
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}