<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Suppression de l'ancienne clé étrangère
        Schema::table('services', function (Blueprint $table) {
            // Laravel 11/12 permet maintenant de vérifier l'existence nativement
            // On tente de supprimer la clé si elle existe
            $table->dropForeign('services_agent_id_foreign');
        });

        // 2. Modification de la colonne et ajout de la nouvelle relation
        Schema::table('services', function (Blueprint $table) {
            // On s'assure que la colonne est prête pour la table agents
            $table->unsignedBigInteger('agent_id')->nullable()->change();

            // On crée la nouvelle relation vers 'agents'
            $table->foreign('agent_id')
                  ->references('id')
                  ->on('agents')
                  ->onUpdate('cascade')
                  ->onDelete('set null'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['agent_id']);
            
            // On remet l'ancienne vers 'users' en cas de rollback
            $table->foreign('agent_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }
};