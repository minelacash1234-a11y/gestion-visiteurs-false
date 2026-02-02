<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration pour ajouter les colonnes de suivi de sécurité.
     */
    public function up(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            // 1. État de l'alerte (Résolue ou non)
            if (!Schema::hasColumn('alertes', 'est_resolue')) {
                $table->boolean('est_resolue')->default(false)->after('message');
            }

            // 2. Traçabilité de l'agent qui a traité l'alerte
            if (!Schema::hasColumn('alertes', 'resolue_par')) {
                $table->unsignedBigInteger('resolue_par')->nullable()->after('est_resolue');
                $table->foreign('resolue_par')->references('id')->on('users')->onDelete('set null');
            }

            // 3. Horodatage de la résolution
            if (!Schema::hasColumn('alertes', 'resolue_at')) {
                $table->timestamp('resolue_at')->nullable()->after('resolue_par');
            }

            // 4. Motif d'escalade (pour le transfert au superviseur)
            if (!Schema::hasColumn('alertes', 'motif_escalade')) {
                $table->text('motif_escalade')->nullable()->after('resolue_at');
            }
        });
    }

    /**
     * Annuler les modifications.
     */
    public function down(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            // Suppression de la clé étrangère d'abord
            $table->dropForeign(['resolue_par']);
            
            // Suppression des colonnes
            $table->dropColumn([
                'est_resolue', 
                'resolue_par', 
                'resolue_at', 
                'motif_escalade'
            ]);
        });
    }
};