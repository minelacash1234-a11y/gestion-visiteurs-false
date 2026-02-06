<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration.
     * Ajoute la colonne agent_id pour lier la visite à un agent physique.
     */
    public function up(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // 1. Ajout de la colonne agent_id après visiteur_id
            // constrained('agents') lie automatiquement à la table 'agents'
            // onDelete('set null') évite de supprimer la visite si l'agent est supprimé
            $table->foreignId('agent_id')
                  ->nullable() 
                  ->after('visiteur_id') 
                  ->constrained('agents')
                  ->onDelete('set null');
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // On supprime d'abord la clé étrangère, puis la colonne
            $table->dropForeign(['agent_id']);
            $table->dropColumn('agent_id');
        });
    }
};