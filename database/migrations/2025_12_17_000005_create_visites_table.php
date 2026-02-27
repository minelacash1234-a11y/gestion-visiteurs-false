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
        // Nettoyage de sécurité avant création
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('visites');
        Schema::enableForeignKeyConstraints();

        Schema::create('visites', function (Blueprint $table) {
            $table->id();

            // 1. IDENTIFIANT UNIQUE
            $table->string('code_visite')->unique();
            
            // 2. RELATIONS (Clés Étrangères)
            // Visiteur (Déjà créé en 000001)
            $table->foreignId('visiteur_id')->constrained('visiteurs')->onDelete('cascade');
            
            // Réceptionniste / Utilisateur système
            $table->foreignId('user_id')->constrained('users'); 

            // Agent / Hôte (On pointe vers 'users' car la table 'agents' semble absente)
            $table->foreignId('agent_id')->nullable()->constrained('users')->onDelete('set null');

            // Salles, Badges et Rendez-vous (Optionnels)
            $table->foreignId('salle_id')->nullable()->constrained('salles')->onDelete('set null');
            $table->foreignId('badge_id')->nullable()->constrained('badges')->onDelete('set null');
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous')->onDelete('set null');
            
            // 3. INFORMATIONS DE DESTINATION (Historisation)
            $table->string('agent_visite');   
            $table->string('service_visite')->nullable(); 
            $table->string('lieu_visite')->nullable(); 
            $table->string('numero_badge')->nullable(); 
            $table->text('motif'); 
            
            // 4. CHRONOLOGIE
            $table->dateTime('heure_entree')->useCurrent(); 
            $table->dateTime('heure_sortie')->nullable();
            $table->dateTime('badge_restitue_at')->nullable(); 
            
            // 5. STATUT
            $table->string('statut')->default('en_cours')->index(); 
            
            $table->timestamps();

            // 6. INDEX DE PERFORMANCE
            $table->index(['heure_entree', 'code_visite']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visites');
    }
};