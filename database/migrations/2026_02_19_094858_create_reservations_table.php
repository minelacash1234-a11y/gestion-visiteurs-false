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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // 1. Relation avec la salle (L'endroit du RDV)
            // onDelete('cascade') supprime les RDV si la salle est supprimée
            $table->foreignId('salle_id')
                  ->constrained('salles')
                  ->onDelete('cascade');

            // 2. Relation avec l'utilisateur (L'auteur de la réservation)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // 3. Détails du rendez-vous
            // 'titre' recevra le 'nom_visiteur' envoyé par le contrôleur
            $table->string('titre'); 
            $table->text('description')->nullable();

            // 4. Organisation temporelle
            // On garde date et time séparés comme demandé pour la logique de conflit
            $table->date('date_reservation');
            $table->time('heure_debut');
            $table->time('heure_fin');

            // 5. Indexation Pro
            // Ajout d'index pour optimiser les performances de recherche par date
            $table->index(['salle_id', 'date_reservation'], 'idx_conflit_salle');
            $table->index('date_reservation'); // Accélère l'affichage du calendrier

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};