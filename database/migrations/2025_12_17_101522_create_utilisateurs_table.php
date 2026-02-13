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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom et Prénom de l'agent
            $table->string('email')->unique(); // Identifiant de connexion
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password'); // Mot de passe sécurisé
            
            // Rôles spécifiques FCPB
            $table->enum('role', ['admin', 'agent', 'responsable'])->default('agent');
            
            // Statut du compte (Pour bloquer l'accès si nécessaire)
            $table->enum('status', ['actif', 'inactif'])->default('actif');
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};