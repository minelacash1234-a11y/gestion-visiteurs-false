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
            
            // 1. Code unique du badge (ex: BDG-001, VIS-101)
            $table->string('code')->unique();
            
            // 2. Type de badge pour filtrer (Visiteur, Prestataire, VIP, Employé)
            $table->string('type')->default('visiteur'); 

            /** * 3. État du badge :
             * - disponible : prêt à être assigné
             * - occupe : actuellement utilisé par une visite en cours
             * - perdu : badge déclaré égaré
             * - defectueux : badge hors d'usage
             */
            $table->enum('statut', ['disponible', 'occupe', 'perdu', 'defectueux'])
                  ->default('disponible')
                  ->index(); // Indexé pour accélérer les requêtes de filtrage

            // 4. Commentaire optionnel (Ex: "Rayé", "Nécessite remplacement")
            $table->text('description')->nullable();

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