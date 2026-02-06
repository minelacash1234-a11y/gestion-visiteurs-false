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
        Schema::table('visites', function (Blueprint $table) {
            // On ajoute agent_id comme clé étrangère vers la table agents
            if (!Schema::hasColumn('visites', 'agent_id')) {
                $table->foreignId('agent_id')
                      ->nullable() 
                      ->after('visiteur_id')
                      ->constrained('agents')
                      ->onDelete('set null'); 
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // Il faut d'abord supprimer la contrainte avant de supprimer la colonne
            if (Schema::hasColumn('visites', 'agent_id')) {
                $table->dropForeign(['agent_id']);
                $table->dropColumn('agent_id');
            }
        });
    }
};