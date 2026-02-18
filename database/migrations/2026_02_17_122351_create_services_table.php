<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Si la table n'existe pas du tout, on la crée proprement
        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                
                // Clé étrangère vers directions
                $table->foreignId('direction_id')
                      ->constrained('directions')
                      ->onDelete('cascade');
                
                $table->string('nom'); 
                $table->string('chef_service_nom')->nullable();
                
                // Email utilisé par : rendez_vous_notification.blade.php [cite: 2026-02-09]
                $table->string('chef_service_email')->nullable(); 
                $table->string('chef_service_telephone')->nullable();
                
                $table->string('bureau_nom')->nullable();
                $table->string('etage')->nullable();
                
                $table->timestamps();
            });
        } 
        // 2. Si la table existe déjà mais qu'il manque la colonne direction_id (ton cas actuel)
        else {
            Schema::table('services', function (Blueprint $table) {
                if (!Schema::hasColumn('services', 'direction_id')) {
                    $table->foreignId('direction_id')
                          ->after('id') // On la place après l'ID pour la propreté
                          ->nullable() // Nullable au début pour éviter les erreurs sur les données existantes
                          ->constrained('directions')
                          ->onDelete('cascade');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};