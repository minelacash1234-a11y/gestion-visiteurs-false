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
                $table->string('batiment')->nullable(); // Ajouté pour la localisation complète
                $table->integer('etage')->default(0); // Changé en integer pour faciliter les tris
                $table->string('type')->default('Réunion'); // Ajouté (Réunion, Conférence, Bureau, etc.)
                
                // 2. Gestion de la capacité & Sécurité
                // Capacité nominale (confort)
                $table->integer('capacite')->default(1); 
                
                // Capacité maximale (Seuil de sécurité pour les alertes dans la vue show)
                $table->integer('capacite_max')->default(2); 
                
                // Compteur en temps réel des personnes présentes
                $table->integer('places_occupees')->default(0); 

                // 3. État de la salle
                // 'Libre', 'Occupée', 'Maintenance', 'Sécurité'
                $table->string('statut')->default('Libre')->index();

                // 4. Métadonnées
                $table->timestamps();
                $table->softDeletes(); // Recommandé pour ne pas perdre l'historique des RDV si une salle est "supprimée"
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