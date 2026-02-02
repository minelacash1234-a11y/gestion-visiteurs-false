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
            
            // Informations Identité
            $table->string('nom')->index(); // Index pour la recherche
            $table->string('prenom')->index();
            $table->string('sexe', 10)->nullable();
            $table->string('photo')->nullable(); // Stockera le chemin du fichier
            $table->date('date_naissance')->nullable();
            $table->string('nationalite')->nullable();
            $table->string('signature')->nullable(); // Renommé pour correspondre au Model
            
            // Contacts
            $table->string('telephone')->unique()->nullable();
            $table->string('email')->unique()->nullable();
            
            // Professionnel
            $table->string('type')->default('externe'); // Plus flexible que enum pour les futurs types
            $table->string('entreprise')->nullable()->index();
            $table->string('fonction')->nullable();
            
            // Pièce d'identité
            $table->string('type_piece'); // CNI, Passeport, Permis, etc.
            $table->string('numero_piece')->unique();
            $table->date('date_expiration_piece')->nullable();
            $table->string('photo_piece')->nullable();
            
            // État et Système
            $table->enum('statut', ['actif', 'inactif', 'blacklisté'])->default('actif');
            $table->softDeletes(); // Suppression logique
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