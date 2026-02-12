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
        Schema::table('rendez_vous', function (Blueprint $table) {
            // 1. Ajout de l'ID de l'agent (Clé étrangère)
            if (!Schema::hasColumn('rendez_vous', 'agent_id')) {
                $table->unsignedBigInteger('agent_id')->after('visiteur_id')->nullable();
                
                // Si votre table s'appelle 'agents', on crée la relation
                $table->foreign('agent_id')->references('id')->on('agents')->onDelete('cascade');
            }

            // 2. Ajout du nom de l'hôte (pour l'affichage rapide)
            if (!Schema::hasColumn('rendez_vous', 'nom_hote')) {
                $table->string('nom_hote')->after('agent_id')->nullable();
            }

            // 3. Ajout de l'email de l'hôte (pour l'envoi des notifications)
            if (!Schema::hasColumn('rendez_vous', 'email_hote')) {
                $table->string('email_hote')->after('nom_hote')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            // On retire les contraintes et les colonnes en cas de rollback
            $table->dropForeign(['agent_id']);
            $table->dropColumn(['agent_id', 'nom_hote', 'email_hote']);
        });
    }
};