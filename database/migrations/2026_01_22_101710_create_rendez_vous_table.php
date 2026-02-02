<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Désactivation pour éviter les erreurs lors du rafraîchissement (migrate:refresh)
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('rendez_vous');
        Schema::enableForeignKeyConstraints();

        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();

            // 1. RELATIONS & ACTEURS
            // Le visiteur concerné
            $table->foreignId('visiteur_id')->constrained('visiteurs')->onDelete('cascade');
            
            // L'hôte (Agent à rencontrer) - On garde les deux options :
            // Soit un lien vers la table users, soit une saisie manuelle (plus flexible)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nom_hote')->nullable()->comment('Nom de l’agent saisi manuellement');
            $table->string('email_hote')->nullable()->comment('Email de l’agent pour les notifications');

            // 2. INFORMATIONS SUR LE RENDEZ-VOUS
            $table->string('objet'); 
            $table->text('notes')->nullable(); // Ancien 'motif', renommé 'notes' pour coller au modèle
            $table->enum('type_rdv', ['Administratif', 'Professionnel', 'Personnel', 'Livraison'])->default('Professionnel');
            $table->date('date_prevue'); // Renommé pour correspondre au Modèle et au Controller
            $table->time('heure_debut'); 
            $table->time('heure_fin')->nullable();
            $table->enum('priorite', ['Normale', 'Urgente', 'Très urgente'])->default('Normale');
            
            // Statut conforme au workflow pro : en_attente, confirme, refuse, termine, annule
            $table->string('statut')->default('en_attente'); 

            // 3. LOCALISATION
            $table->string('site')->nullable(); // Bâtiment ou Site principal
            $table->string('batiment')->nullable();
            $table->string('etage')->nullable();
            $table->string('salle_bureau')->nullable();

            // 4. TEMPS RÉEL & TRAÇABILITÉ (Pour le Check-in/Check-out)
            $table->dateTime('date_entree')->nullable();
            $table->dateTime('date_sortie')->nullable();
            $table->string('badge_numero')->nullable();
            $table->string('qr_code_token')->unique()->nullable();

            // 5. AUDIT
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};