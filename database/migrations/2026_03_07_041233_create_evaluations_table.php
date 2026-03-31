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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();

            // Relation avec la table visites (Indispensable)
            // Si la visite est supprimée, l'avis disparaît aussi.
            $table->foreignId('visite_id')
                  ->constrained('visites')
                  ->onDelete('cascade');

            /**
             * CORRECTION CRUCIALE : agent_id doit être nullable.
             * Cela permet d'enregistrer l'avis même si l'agent (ex: Malo, Mohamed)
             * n'est pas encore créé dans la table 'users'.
             */
            $table->foreignId('agent_id')
                  ->nullable() 
                  ->constrained('users')
                  ->onDelete('set null');

            // Notes de satisfaction (tinyInteger est parfait pour des notes de 1 à 5)
            $table->tinyInteger('accueil')->default(0)->comment('Note de 1 à 5');
            $table->tinyInteger('rapidite')->default(0)->comment('Note de 1 à 5');
            $table->tinyInteger('satisfaction_globale')->default(0)->comment('Note de 1 à 5');

            // Commentaire libre
            $table->text('commentaire')->nullable();

            // Date de création et de mise à jour
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};