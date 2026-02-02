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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            
            // La clé unique (ex: 'visite_duree_max')
            $table->string('key')->unique();
            
            // La valeur (Text pour supporter du JSON ou de longs textes)
            $table->text('value')->nullable();
            
            // Groupement pour l'affichage dans l'interface (ex: 'securite', 'branding')
            $table->string('group')->index();
            
            // Type de donnée pour le cast automatique (string, boolean, integer, image)
            $table->string('type')->default('string');
            
            // Libellé lisible pour l'humain et description pour l'UI
            $table->string('label')->nullable();
            $table->string('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};