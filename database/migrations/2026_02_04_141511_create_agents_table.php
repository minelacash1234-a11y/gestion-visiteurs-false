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

            // 2. Identifiant professionnel
            // Correction : Suppression de after() et ajout de nullable pour éviter les blocages SQL
            $table->string('matricule')->unique()->nullable()->index();

            // 3. Informations personnelles & Contact
            $table->string('nom_complet')->index();
            $table->string('email')->unique()->nullable();
            $table->string('telephone')->nullable(); // Mis en nullable par prudence pour les tests
            $table->string('fonction')->nullable();  // Idem

            // 4. Gestion de l'image
            $table->string('photo')->nullable();

            // 5. Affectation
            $table->foreignId('salle_id')
                  ->nullable()
                  ->constrained('salles')
                  ->onDelete('set null');

            // 6. Rôles et Droits
            $table->string('role')->default('Personnel'); // String est plus souple que enum pour les évolutions

            // 7. États de l'agent
            $table->string('statut')->default('Actif');
            $table->boolean('disponible')->default(true);
            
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