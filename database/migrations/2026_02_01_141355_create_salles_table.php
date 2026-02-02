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
        // On vérifie si la table existe déjà pour éviter les conflits
        if (!Schema::hasTable('salles')) {
            Schema::create('salles', function (Blueprint $table) {
                $table->id();

                // Informations descriptives
                $table->string('nom')->unique(); 
                $table->string('etage'); 
                $table->integer('capacite')->default(0); 
                
                // État de la salle (Indexé pour les performances du Dashboard)
                $table->string('statut')->default('disponible')->index();

                $table->timestamps();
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