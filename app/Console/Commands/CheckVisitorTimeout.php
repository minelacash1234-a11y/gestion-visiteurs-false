<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Visite;
use App\Models\Alerte;
use Carbon\Carbon;

class CheckVisitorTimeout extends Command
{
    /**
     * Le nom et la signature de la commande (ce que vous tapez dans le terminal).
     */
    protected $signature = 'visitor:check-timeout';

    /**
     * La description de la commande.
     */
    protected $description = 'Vérifie les visiteurs qui ont dépassé leur heure de sortie prévue et génère des alertes.';

    public function handle()
    {
        $this->info('Vérification des dépassements de temps en cours...');

        // 1. Récupérer les visites actives (pas encore sorties) dont l'heure de sortie est dépassée
        $visitesEnRetard = Visite::whereNull('heure_sortie_reelle')
            ->where('heure_sortie_prevue', '<', Carbon::now())
            ->get();

        if ($visitesEnRetard->isEmpty()) {
            $this->comment('Aucun dépassement détecté.');
            return 0;
        }

        $count = 0;
        foreach ($visitesEnRetard as $visite) {
            // 2. Créer une alerte uniquement si elle n'existe pas déjà pour cette visite
            // Cela évite de créer 100 alertes pour le même visiteur
            $alerteExistante = Alerte::where('visite_id', $visite->id)
                ->where('type', 'Depassement_Temps')
                ->where('statut', 'active')
                ->exists();

            if (!$alerteExistante) {
                Alerte::create([
                    'visite_id' => $visite->id,
                    'type'      => 'Depassement_Temps',
                    'message'   => "ALERTE : Le visiteur " . $visite->visiteur->nom . " est toujours présent (Sortie prévue à " . $visite->heure_sortie_prevue->format('H:i') . ").",
                    'priorite'  => 'critique',
                    'statut'    => 'active',
                ]);
                $count++;
            }
        }

        $this->success("$count nouvelles alertes de sécurité générées !");
        return 0;
    }
}