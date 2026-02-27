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
            
            // Relation avec l'utilisateur (Traçabilité)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // Relation avec la visite (Celle qui causait l'erreur "Column not found")
            // On la met en nullable() dès le départ pour satisfaire la migration de février
            $table->foreignId('visite_id')
                  ->nullable() 
                  ->constrained('visites')
                  ->onDelete('cascade');

            // Relation avec la salle (Localisation)
            $table->foreignId('salle_id')
                  ->nullable()
                  ->constrained('salles')
                  ->onDelete('set null');

            // Contenu de l'alerte
            $table->string('titre', 150);
            
            /** * On garde 'message' comme colonne principale car les migrations 
             * de suivi de sécurité l'exigent.
             */
            $table->text('message'); 
            $table->text('description')->nullable();

            // Catégorisation
            $table->enum('type', ['travaux', 'maintenance', 'danger_modere', 'exercice', 'securite'])
                  ->default('maintenance');
            
            $table->enum('priorite', ['basse', 'moyenne', 'haute'])
                  ->default('moyenne');
            
            $table->enum('statut', ['actif', 'resolu', 'ignore'])
                  ->default('actif');

            /**
             * AJOUT ANTICIPÉ : Demandé par la migration de suivi de sécurité
             */
            $table->boolean('est_resolue')->default(false);

            // Indexation pour les performances (Recherche rapide par statut/priorité)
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