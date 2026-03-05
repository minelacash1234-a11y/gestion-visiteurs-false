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
            
            /**
             * CORRECTION EFFECTUÉE : 
             * L'erreur SQL 1452 indiquait que agent_id cherchait dans 'users'.
             * On le pointe désormais sur 'agents' pour correspondre à votre logique métier.
             */
            $table->foreignId('agent_id')->nullable()->constrained('agents')->onDelete('set null');
            
            // Champs de secours (Denormalisation pour les historiques)
            $table->string('nom_hote')->nullable();
            $table->string('email_hote')->nullable();

            // 2. INFORMATIONS SUR LE RENDEZ-VOUS
            $table->string('objet')->index(); 
            $table->text('notes')->nullable(); 
            
            // AJOUT : Colonne pour le motif de refus ou de décision (ex: "FAMILLE")
            $table->text('reponse_agent')->nullable(); 
            $table->text('motif_statut')->nullable(); 

            $table->string('type_rdv')->default('Professionnel'); 
            
            // Harmonisation avec le contrôleur (date_rdv est le champ principal)
            $table->date('date_rdv')->index(); 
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
            $table->string('salle_bureau')->nullable();

            // 4. TEMPS RÉEL & TRAÇABILITÉ
            $table->dateTime('date_entree')->nullable();
            $table->dateTime('date_sortie')->nullable();
            
            // Relation avec badge
            $table->foreignId('badge_id')->nullable()->constrained('badges')->onDelete('set null');
            $table->string('badge_numero_manuel')->nullable(); 
            
            // Sécurité & QR Code
            $table->string('qr_code_token')->unique()->nullable();
            $table->string('qr_code_path')->nullable(); 

            // 5. AUDIT (Ici on garde 'users' car c'est l'utilisateur connecté qui crée le RDV)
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