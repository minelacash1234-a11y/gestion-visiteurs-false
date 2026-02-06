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

                // 1. Informations descriptives
                $table->string('nom')->unique(); 
                $table->string('etage'); 
                
                // 2. Gestion de la capacité (AJOUTÉ/CORRIGÉ)
                // On met une capacité par défaut de 1 au lieu de 0 pour éviter les divisions par zéro
                $table->integer('capacite')->default(1); 
                
                // Nouveau champ pour suivre le nombre de personnes actuellement dans la salle
                $table->integer('places_occupees')->default(0); 

                // 3. État de la salle
                // Changement du défaut à 'Libre' pour correspondre à votre logique de contrôleur
                $table->string('statut')->default('Libre')->index();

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