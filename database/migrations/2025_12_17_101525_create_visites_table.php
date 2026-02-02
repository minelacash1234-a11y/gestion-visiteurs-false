<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visites', function (Blueprint $table) {
            $table->id();
            // Code généré automatiquement (ex: VIS-2026-ABC123)
            $table->string('code_visite')->unique()->nullable();
            
            // --- 1. RELATIONS (Clés Étrangères) ---
            $table->foreignId('visiteur_id')->constrained('visiteurs')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); 
            $table->foreignId('salle_id')->nullable()->constrained('salles')->onDelete('set null');
            $table->foreignId('badge_id')->nullable()->constrained('badges')->onDelete('set null');
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous')->onDelete('set null');
            
            // --- 2. INFORMATIONS DE DESTINATION ---
            $table->string('service_visite'); 
            $table->string('agent_visite');   
            $table->string('motif');
            $table->string('numero_badge')->nullable(); // On garde pour l'historique textuel
            $table->string('lieu_visite')->nullable();   // Pour précision manuelle si besoin
            
            // --- 3. CHRONOLOGIE ---
            $table->dateTime('heure_entree'); 
            $table->dateTime('heure_sortie')->nullable();
            $table->dateTime('badge_restitue_at')->nullable(); 
            
            // --- 4. STATUT ---
            // Utilisation de string au lieu de enum pour plus de souplesse
            $table->string('statut')->default('en_cours'); 
            
            $table->timestamps();

            // Index pour accélérer les recherches fréquentes
            $table->index(['statut', 'heure_entree']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visites');
    }
};