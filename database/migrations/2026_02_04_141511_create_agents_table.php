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
        Schema::create('agents', function (Blueprint $table) {
            // 1. Identifiant technique
            $table->id();

            // 2. Identifiant professionnel (Matricule auto-généré)
            $table->string('matricule')->unique()->after('id');

            // 3. Informations personnelles & Contact
            $table->string('nom_complet');
            $table->string('email')->unique()->nullable();
            $table->string('telephone'); // Retrait du nullable pour la sécurité
            $table->string('fonction');  // Obligatoire pour le badge

            // 4. Gestion de l'image (Chemin vers la photo)
            $table->string('photo')->nullable();

            // 5. Affectation (Lien avec le Bureau/Salle)
            $table->foreignId('salle_id')
                  ->nullable()
                  ->constrained('salles')
                  ->onDelete('set null');

            // 6. Rôles et Droits (Enum pour plus de rigueur)
            $table->enum('role', ['Personnel', 'Accueil', 'Responsable', 'Admin'])
                  ->default('Personnel');

            // 7. États de l'agent
            $table->enum('statut', ['Actif', 'Inactif'])
                  ->default('Actif');
            
            $table->boolean('disponible')->default(true); // Pour savoir s'il est au bureau en temps réel
            
            // 8. Traçabilité
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};