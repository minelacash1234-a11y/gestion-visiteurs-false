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
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            
            // Traçabilité : Qui a créé l'alerte
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // Localisation : Où se passe l'incident
            $table->foreignId('salle_id')
                  ->nullable()
                  ->constrained('salles')
                  ->onDelete('set null');

            // Contenu
            $table->string('titre', 150);
            $table->text('description');

            // Catégorisation avec valeurs par défaut
            $table->enum('type', ['travaux', 'maintenance', 'danger_modere', 'exercice'])
                  ->default('maintenance');
            
            $table->enum('priorite', ['basse', 'moyenne', 'haute'])
                  ->default('moyenne');
            
            $table->enum('statut', ['actif', 'resolu', 'ignore'])
                  ->default('actif');

            // Indexation pour les performances de recherche
            $table->index(['statut', 'priorite']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};