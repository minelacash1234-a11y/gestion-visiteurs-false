<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécutez la migration pour créer la table 'salles'.
     */
    public function up(): void
    {
        if (!Schema::hasTable('salles')) {
            Schema::create('salles', function (Blueprint $table) {
                $table->id();

                // 1. Informations descriptives & Localisation
                $table->string('nom')->unique(); 
                $table->string('batiment')->nullable(); 
                $table->string('etage')->default('0'); // Changé en string pour gérer "RDC", "Mezzanine", etc.
                $table->string('type')->default('Bureau'); 
                
                // 2. Gestion de la capacité & Sécurité
                $table->integer('capacite')->default(1); 
                $table->integer('capacite_max')->default(2); 
                $table->integer('places_occupees')->default(0); 

                // 3. État de la salle
                // 'Libre', 'Occupée', 'Maintenance', 'Sécurité', 'Partielle', 'Réservée'
                $table->string('statut')->default('Libre')->index();

                // 4. Informations techniques (La colonne qui manquait !)
                $table->text('commentaire_technique')->nullable();

                // 5. Métadonnées
                $table->timestamps();
                $table->softDeletes(); // Important pour l'historique des visites
            });
        }
    }

    /**
     * Annulez la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('salles');
    }
};