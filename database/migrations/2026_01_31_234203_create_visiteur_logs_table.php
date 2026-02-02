<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration (Création de la table)
     */
    public function up(): void
    {
        Schema::create('visiteur_logs', function (Blueprint $table) {
            $table->id();

            // Relation avec le visiteur (Si le visiteur est supprimé, ses logs le sont aussi)
            $table->foreignId('visiteur_id')
                  ->constrained('visiteurs')
                  ->onDelete('cascade');

            // Relation avec l'utilisateur/agent qui a effectué l'action
            $table->foreignId('user_id')
                  ->constrained('users');

            // Type d'action : 'actif' ou 'bloque'
            $table->string('action');

            // Raison du blocage ou commentaire libre
            $table->text('motif')->nullable();

            // Date et heure de l'action
            $table->timestamps();
        });
    }

    /**
     * Annuler la migration (Suppression de la table)
     */
    public function down(): void
    {
        Schema::dropIfExists('visiteur_logs');
    }
};