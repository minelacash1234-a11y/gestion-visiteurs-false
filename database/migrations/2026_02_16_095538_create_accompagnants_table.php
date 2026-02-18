<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute la migration.
     */
    public function up(): void
    {
        Schema::create('accompagnants', function (Blueprint $table) {
            // L'ID auto-incrémenté commence par défaut à 1
            $table->id();

            // Relation avec la table visites
            // L'index est automatiquement créé par foreignId, mais on peut le préciser
            $table->foreignId('visite_id')
                  ->constrained('visites')
                  ->onDelete('cascade');

            // Informations d'identité
            $table->string('nom_complet');
            
            // Ajout du type et numéro de pièce (souvent requis pour les registres de sécurité)
            $table->string('type_piece')->nullable()->comment('CNIB, Passeport, Permis');
            $table->string('numero_piece')->nullable()->index();

            // Stockage de la preuve d'identité
            $table->string('photo_cnib')->nullable()->comment('Lien vers le stockage de la pièce d\'identité');

            // Timestamps standards
            $table->timestamps();
            
            // Index composite pour optimiser les rapports si besoin
            $table->index(['visite_id', 'nom_complet']);
        });
    }

    /**
     * Annule la migration.
     */
    public function down(): void
    {
        // On désactive les contraintes pour éviter des erreurs lors du rollback massif
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('accompagnants');
        Schema::enableForeignKeyConstraints();
    }
};