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
        Schema::create('visiteurs', function (Blueprint $table) {
            $table->id();
            
            // 1. Informations Identité
            $table->string('nom')->index(); 
            $table->string('prenom')->index();
            $table->string('sexe', 10)->nullable();
            $table->string('photo')->nullable(); 
            $table->date('date_naissance')->nullable();
            $table->string('nationalite')->nullable();
            $table->text('signature')->nullable(); // Changé en text car une signature Base64 est longue
            
            // 2. Contacts
            // On retire unique() sur le téléphone/email pour les tests ou on accepte le null
            $table->string('telephone')->nullable()->index(); 
            $table->string('email')->nullable()->index();
            
            // 3. Professionnel
            // Correction CRITIQUE : Ajout d'une valeur par défaut pour éviter l'erreur Tinker
            $table->string('type')->default('Physique'); 
            $table->string('entreprise')->nullable()->index();
            $table->string('fonction')->nullable();
            
            // 4. Pièce d'identité
            // Rendus nullable() pour permettre la création d'un visiteur rapide sans pièce
            $table->string('type_piece')->nullable(); 
            $table->string('numero_piece')->nullable()->index();
            $table->date('date_expiration_piece')->nullable();
            $table->string('photo_piece')->nullable();
            
            // 5. État et Système
            // Utilisation d'un string simple ou enum avec valeur par défaut
            $table->string('statut')->default('actif')->index(); 
            
            $table->softDeletes(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visiteurs');
    }
};