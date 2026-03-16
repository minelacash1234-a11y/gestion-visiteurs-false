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
        // Sécurité : Supprime la table si elle existe déjà pour éviter les conflits
        Schema::dropIfExists('audit_logs');

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // --- QUI ? ---
            // On utilise nullOnDelete pour garder le log même si l'utilisateur est supprimé
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // --- QUOI ? ---
            $table->string('action'); // Exemple: CREATE_USER, UPDATE_VISIT, LOGIN
            $table->string('table_name')->nullable(); // La table impactée
            $table->unsignedBigInteger('record_id')->nullable(); // L'ID de la ligne modifiée

            // --- DÉTAILS ---
            // On utilise 'longText' au cas où les changements seraient très volumineux
            $table->longText('old_values')->nullable(); 
            $table->longText('new_values')->nullable();

            // --- CONTEXTE ---
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable(); // Infos sur le navigateur/appareil

            $table->timestamps();

            // --- INDEX DE PERFORMANCE ---
            // Indispensable pour que la page "Audit & Logs" ne rame pas plus tard
            $table->index('action');
            $table->index(['table_name', 'record_id']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};