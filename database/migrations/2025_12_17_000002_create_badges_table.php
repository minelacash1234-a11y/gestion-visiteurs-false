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
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            
            // 1. Code unique du badge (ex: BDG-001)
            // Ajout de 'index' pour optimiser les recherches par code
            $table->string('code')->unique()->index();
            
            // 2. Type de badge (Visiteur, Prestataire, VIP)
            $table->string('type')->default('visiteur'); 

            /** * 3. État du badge :
             * Indexé pour accélérer le filtrage des badges 'disponibles' 
             * dans votre formulaire d'enregistrement de visite.
             */
            $table->enum('statut', ['disponible', 'occupe', 'perdu', 'defectueux'])
                  ->default('disponible')
                  ->index();

            // 4. Commentaire optionnel
            $table->text('description')->nullable();

            // 5. SoftDeletes : permet de "supprimer" un badge du système 
            // tout en gardant les traces dans la table 'visites' (intégrité référentielle)
            $table->softDeletes();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('badges');
    }
};