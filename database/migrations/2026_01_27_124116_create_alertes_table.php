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
            
            // Relation avec l'utilisateur (Auteur de l'alerte)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // Relation avec la visite (Si l'alerte concerne un visiteur précis)
            $table->foreignId('visite_id')
                  ->nullable() 
                  ->constrained('visites')
                  ->onDelete('cascade');

            // Relation avec la salle (Périmètre concerné)
            $table->foreignId('salle_id')
                  ->nullable()
                  ->constrained('salles')
                  ->onDelete('set null');

            // Contenu de l'alerte
            $table->string('titre', 150); // Objet du message
            $table->text('message');      // Contenu détaillé
            $table->text('description')->nullable();

            // Catégorisation
            // AJOUT : 'danger_modere' et 'travaux' pour correspondre au formulaire
            $table->enum('type', ['travaux', 'maintenance', 'danger_modere', 'exercice', 'securite'])
                  ->default('maintenance');
            
            // CORRECTION : Utilisation de 'normale' et 'haute' pour stopper l'erreur SQL "Data truncated"
            $table->enum('priorite', ['normale', 'haute'])
                  ->default('normale');
            
            $table->enum('statut', ['actif', 'resolu', 'ignore'])
                  ->default('actif');

            // Suivi de l'état
            $table->boolean('est_resolue')->default(false);

            // Indexation pour les performances
            $table->index(['statut', 'priorite']);
            $table->index('created_at'); // Utile pour le journal chronologique
            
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