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
                // Correction : Utilisation d'un integer pour l'étage pour faciliter les tris, 0 par défaut pour RDC
                $table->integer('etage')->default(0); 
                $table->string('type')->default('Bureau'); // Bureau, Réunion, Salle Informatique, etc.
                
                // 2. Gestion de la capacité (CRUCIAL pour éviter le bug "Salle Complète")
                // On met default(1) pour s'assurer qu'une salle n'est jamais "bloquée" à 0 par erreur
                $table->integer('capacite')->default(1)->comment('Capacité totale d\'accueil');
                $table->integer('capacite_max')->default(1)->comment('Limite stricte de sécurité');
                
                // Suivi en temps réel de l'occupation
                $table->integer('places_occupees')->default(0); 

                // 3. État et Mode de Gestion
                // On ajoute 'mode_gestion' car votre interface l'utilise (Auto/Manuel)
                $table->string('mode_gestion')->default('Automatique'); 
                $table->string('statut')->default('Libre')->index();
                $table->string('statut_manuel')->nullable();

                // 4. Informations techniques
                $table->text('commentaire_technique')->nullable();

                // 5. Métadonnées
                $table->timestamps();
                $table->softDeletes(); 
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