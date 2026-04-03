<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Audit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CleanOldAudits extends Command
{
    /**
     * Le nom et la signature de la commande console.
     * Utilisation : php artisan audit:clean
     */
    protected $signature = 'audit:clean {--months=6 : Le nombre de mois de conservation}';

    /**
     * La description de la commande.
     */
    protected $description = 'Supprime les logs d\'audit plus vieux que la période définie (par défaut 6 mois)';

    /**
     * Exécute la commande.
     */
    public function handle()
    {
        // 1. Récupération du paramètre de mois (par défaut 6)
        $months = (int) $this->option('months');
        $dateLimite = Carbon::now()->subMonths($months);

        $this->info("Nettoyage des logs antérieurs au : " . $dateLimite->format('d/m/Y'));

        // 2. Comptage avant suppression pour le rapport
        $count = Audit::where('created_at', '<', $dateLimite)->count();

        if ($count === 0) {
            $this->comment("Aucun log ancien à supprimer.");
            return 0;
        }

        // 3. Suppression effective
        Audit::where('created_at', '<', $dateLimite)->delete();

        // 4. Journalisation du résultat
        $message = "Succès : $count logs d'audit anciens ont été supprimés.";
        
        $this->info($message);
        Log::info($message);

        return 0;
    }
}