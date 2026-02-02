<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration.
     */
    public function up(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            /**
             * 1. On change le type de ENUM à STRING.
             * 2. Cela permet d'accepter 'terminee' (avec deux 'e') sans erreur SQL.
             * 3. 'change()' nécessite souvent le package doctrine/dbal.
             */
            $table->string('statut', 30)->default('en_cours')->change();
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // Retour au format ENUM si nécessaire
            $table->enum('statut', ['en_cours', 'termine'])->default('en_cours')->change();
        });
    }
};