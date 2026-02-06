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
        Schema::table('agents', function (Blueprint $table) {
            // On ajoute la colonne statut
            // default('Actif') évite que les agents existants se retrouvent avec une valeur vide
            $table->string('statut')->default('Actif')->after('fonction');
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            // Supprimer la colonne si on fait un migrate:rollback
            $table->dropColumn('statut');
        });
    }
};