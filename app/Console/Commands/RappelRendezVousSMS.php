<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RendezVous;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RappelRendezVousSMS extends Command
{
    /**
     * Le nom et la signature de la commande.
     * Usage: php artisan rappel:rdv-sms {minutes=60}
     */
    protected $signature = 'rappel:rdv-sms {minutes=60 : Le délai avant le RDV en minutes}';

    /**
     * La description de la commande.
     */
    protected $description = 'Envoie un rappel SMS aux visiteurs dont le rendez-vous approche';

    /**
     * Exécute la commande.
     */
    public function handle()
    {
        $delai = (int) $this->argument('minutes');
        
        // On cherche les RDV confirmés prévus exactement dans X minutes
        // Fenêtre de tir : entre (maintenant + delai) et (maintenant + delai + 5min)
        $debutFenetre = Carbon::now()->addMinutes($delai);
        $finFenetre = Carbon::now()->addMinutes($delai + 10);

        $rdvs = RendezVous::where('statut', RendezVous::STATUT_CONFIRME)
            ->whereDate('date_rdv', Carbon::today())
            ->whereBetween('heure_debut', [
                $debutFenetre->format('H:i:s'), 
                $finFenetre->format('H:i:s')
            ])
            ->with('visiteur')
            ->get();

        if ($rdvs->isEmpty()) {
            $this->info("Aucun rappel à envoyer pour le moment.");
            return 0;
        }

        $this->info("Envoi de " . $rdvs->count() . " rappel(s)...");

        foreach ($rdvs as $rdv) {
            if ($rdv->visiteur && $rdv->visiteur->telephone) {
                $this->envoyerSMS($rdv);
            }
        }

        $this->info("Traitement terminé.");
        return 0;
    }

    /**
     * Logique d'envoi du SMS (intégration API)
     */
    protected function envoyerSMS($rdv)
    {
        $telephone = $rdv->visiteur->telephone;
        $message = "Rappel FCPB : Bonjour {$rdv->visiteur->prenom}, votre RDV avec {$rdv->nom_hote} est prévu à {$rdv->heure_debut}. Merci de vous présenter à l'accueil.";

        try {
            // Ici, intégrez votre service (Twilio, Vonage, Orange SMS, etc.)
            // Exemple fictif :
            // SMS::to($telephone)->send($message);
            
            Log::info("SMS de rappel envoyé à {$telephone} pour le RDV #{$rdv->id}");
            $this->line("Dépêché : SMS envoyé à {$telephone}");
        } catch (\Exception $e) {
            Log::error("Échec envoi SMS RDV #{$rdv->id} : " . $e->getMessage());
        }
    }
}