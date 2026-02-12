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
        Schema::create('visites', function (Blueprint $table) {
            $table->id();

            // 1. IDENTIFIANT UNIQUE DE VISITE
            // Format : VIS-20260208-ABCDE
            $table->string('code_visite')->unique();
            
            // 2. RELATIONS (Clés Étrangères)
            // Cascade sur visiteur : si on supprime un visiteur, on supprime son historique (RGPD)
            $table->foreignId('visiteur_id')->constrained('visiteurs')->onDelete('cascade');
            
            // L'utilisateur (réceptionniste) qui a enregistré la visite
            $table->foreignId('user_id')->constrained('users'); 

            // L'agent (employé) qui reçoit le visiteur (AJOUTÉ pour la cohérence avec le Controller)
            $table->foreignId('agent_id')->constrained('agents')->onDelete('restrict');

            // La salle ou le bureau
            $table->foreignId('salle_id')->nullable()->constrained('salles')->onDelete('set null');

            // Le badge physique
            $table->foreignId('badge_id')->nullable()->constrained('badges')->onDelete('set null');

            // Lien optionnel avec un rendez-vous
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous')->onDelete('set null');
            
            // 3. INFORMATIONS DE DESTINATION (Denormalisation pour l'historique)
            // On stocke le nom de l'agent et du service au moment de la visite 
            // au cas où l'agent change de service ou quitte l'entreprise plus tard.
            $table->string('agent_visite');   // Nom complet de l'agent
            $table->string('service_visite'); // Service/Direction
            $table->string('lieu_visite')->nullable(); // Précision (ex: Bureau 202)
            $table->string('numero_badge')->nullable(); // Code du badge (ex: B-001)
            $table->text('motif'); // Changé en text pour permettre des descriptions longues
            
            // 4. CHRONOLOGIE
            $table->dateTime('heure_entree')->useCurrent(); 
            $table->dateTime('heure_sortie')->nullable();
            $table->dateTime('badge_restitue_at')->nullable(); 
            
            // 5. STATUT (en_cours, termine, annule)
            $table->string('statut')->default('en_cours')->index(); 
            
            $table->timestamps();

            // 6. INDEX DE PERFORMANCE
            // Pour accélérer les recherches par date et par code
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