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
        // Sécurité pour éviter les conflits au refresh
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('services');
        Schema::enableForeignKeyConstraints();

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            
            // 1. Relation avec la Direction (Doit être créée avant ce fichier)
            $table->foreignId('direction_id')->constrained('directions')->onDelete('cascade');
            
            // 2. Relation avec l'Agent (Chef de Service)
            /** * CORRECTION CRUCIALE : 
             * On remplace 'agents' par 'users' car c'est la table qui existe réellement.
             * On ajoute nullable() au cas où un service n'a pas encore de chef attitré.
             */
            $table->foreignId('agent_id')->nullable()->constrained('users')->onDelete('cascade');

            // 3. Informations du Service
            $table->string('nom')->unique(); // ex: Service Informatique
            $table->string('code')->nullable(); // ex: SERV-INFO
            $table->text('description')->nullable();
            $table->boolean('est_actif')->default(true);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('services');
        Schema::enableForeignKeyConstraints();
    }
};