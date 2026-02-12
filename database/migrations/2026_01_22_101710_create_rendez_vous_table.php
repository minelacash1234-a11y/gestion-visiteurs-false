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
        // Désactivation pour éviter les erreurs lors du rollback/refresh
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('rendez_vous');
        Schema::enableForeignKeyConstraints();

        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();

            // 1. RELATIONS & ACTEURS
            // Le visiteur (obligatoire)
            $table->foreignId('visiteur_id')->constrained('visiteurs')->onDelete('cascade');
            
            // L'agent (Hôte) : lié à la table agents
            $table->foreignId('agent_id')->nullable()->constrained('agents')->onDelete('set null');
            
            // Champs de secours (Denormalisation pour les historiques)
            $table->string('nom_hote')->nullable();
            $table->string('email_hote')->nullable();

            // 2. INFORMATIONS SUR LE RENDEZ-VOUS
            $table->string('objet')->index(); 
            $table->text('notes')->nullable(); 
            $table->string('type_rdv')->default('Professionnel'); 
            
            // --- CORRECTION CRUCIALE ICI ---
            // On utilise 'date_rdv' comme nom principal pour correspondre à votre contrôleur et Tinker
            $table->date('date_rdv')->index(); 
            // On garde 'date_prevue' en nullable au cas où d'anciens scripts l'utilisent encore
            $table->date('date_prevue')->nullable(); 
            
            $table->time('heure_debut'); 
            $table->time('heure_fin')->nullable();
            $table->string('priorite')->default('Normale'); 
            
            // Statut : en_attente, confirme, en_cours, refuse, termine, annule
            $table->string('statut')->default('en_attente')->index(); 

            // 3. LOCALISATION
            $table->string('site')->nullable(); 
            $table->string('batiment')->nullable();
            $table->string('etage')->nullable();
            $table->string('salle_bureau')->nullable(); // Bureau ou salle de réunion

            // 4. TEMPS RÉEL & TRAÇABILITÉ (Check-in / Check-out)
            $table->dateTime('date_entree')->nullable();
            $table->dateTime('date_sortie')->nullable();
            
            // Relation avec un badge physique (optionnel)
            $table->foreignId('badge_id')->nullable()->constrained('badges')->onDelete('set null');
            $table->string('badge_numero_manuel')->nullable(); // Si saisie manuelle sans table badge
            
            // Sécurité & QR Code
            $table->string('qr_code_token')->unique()->nullable();
            $table->string('qr_code_path')->nullable(); 

            // 5. AUDIT (Qui a créé le RDV)
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};