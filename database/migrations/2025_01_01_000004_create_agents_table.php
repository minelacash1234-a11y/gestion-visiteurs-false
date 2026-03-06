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

            // 2. Identifiant professionnel (FCPB-26-XXX)
            // nullable car généré par le Boot du modèle [cite: 2026-01-31]
            $table->string('matricule')->unique()->nullable()->index();

            // 3. Informations personnelles & Contact
            $table->string('nom_complet')->index();
            $table->string('email')->unique()->nullable();
            $table->string('telephone')->unique()->nullable(); // Unique pour éviter les doublons
            $table->string('fonction')->nullable(); 

            // 4. Gestion de l'image (Chemin vers storage/agents/photos)
            $table->string('photo')->nullable();

            // 5. Affectations (Liaisons cruciales pour la localisation)
            // Lien vers le service (Ex: Comptabilité, RH)
            $table->foreignId('service_id')
                  ->nullable() 
                  ->constrained('services')
                  ->onDelete('set null');

            // Lien vers le bureau physique (Salle)
            // Indispensable pour éviter les erreurs "Étage undefined"
            $table->foreignId('salle_id')
                  ->nullable()
                  ->constrained('salles')
                  ->onDelete('set null');

            // 6. Liaison avec le compte utilisateur (Accès système)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            // 7. États et Droits
            $table->string('role')->default('Personnel'); // Personnel, Manager, Admin
            $table->string('statut')->default('Actif');   // Actif, Inactif, Suspension
            
            /**
             * Ce champ 'disponible' est piloté par :
             * - L'interdiction 12h30-13h30 [cite: 2026-02-09]
             * - La fermeture à 16h00 [cite: 2026-02-09]
             */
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