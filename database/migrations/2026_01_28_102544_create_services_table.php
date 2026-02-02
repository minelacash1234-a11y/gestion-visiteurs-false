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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique(); // Nom du service (ex: Comptabilité, Direction Générale)
            $table->string('code')->nullable(); // Code abrégé (ex: COMPTA, DIR)
            $table->string('responsable')->nullable(); // Nom du chef de service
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
        // Avant de supprimer la table, il faut s'assurer qu'aucune contrainte 
        // de clé étrangère ne bloque l'opération dans la table 'visites'
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('services');
        Schema::enableForeignKeyConstraints();
    }
};