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
            // onDelete('cascade') : si une visite est supprimée, l'évaluation l'est aussi.
            $table->foreignId('visite_id')
                  ->constrained('visites')
                  ->onDelete('cascade');

            // La colonne qui manquait lors de votre test Tinker
            // On la lie à la table des agents (ou users selon votre structure)
            $table->foreignId('agent_id')
                  ->nullable()
                  ->constrained('users') // ou 'agents' si votre table s'appelle ainsi
                  ->onDelete('set null');

            // Notes de satisfaction (utilisons tinyInteger pour économiser de l'espace)
            $table->tinyInteger('accueil')->comment('Note de 1 à 5');
            $table->tinyInteger('rapidite')->comment('Note de 1 à 5');
            $table->tinyInteger('satisfaction_globale')->comment('Note de 1 à 5');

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