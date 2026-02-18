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
            // nullable() est correct ici car le matricule est généré par le boot() du modèle après instanciation
            $table->string('matricule')->unique()->nullable()->index();

            // 3. Informations personnelles & Contact
            $table->string('nom_complet')->index();
            $table->string('email')->unique()->nullable();
            $table->string('telephone')->nullable(); 
            $table->string('fonction')->nullable(); 

            // 4. Gestion de l'image
            $table->string('photo')->nullable();

            // 5. Affectations (Liaisons cruciales)
            // AJOUT : Lien vers le service (Indispensable pour corriger l'erreur RelationNotFoundException)
            $table->foreignId('service_id')
                  ->nullable() 
                  ->constrained('services')
                  ->onDelete('set null');

            $table->foreignId('salle_id')
                  ->nullable()
                  ->constrained('salles')
                  ->onDelete('set null');

            // 6. Rôles, Droits et Liaison Utilisateur
            $table->string('role')->default('Personnel');
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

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