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
        Schema::table('audit_logs', function (Blueprint $table) {
            // 1. foreignId crée une colonne BIGINT UNSIGNED
            // 2. after('id') la place logiquement au début
            // 3. nullable() évite de casser les anciens logs qui n'ont pas d'auteur
            // 4. constrained('users') lie automatiquement à la table users
            // 5. cascadeOnDelete() ou nullOnDelete() selon votre besoin métier
            $table->foreignId('user_id')
                  ->after('id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Optionnel : Ajouter un index si vous comptez filtrer souvent par utilisateur
            // $table->index('user_id'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            // On supprime d'abord la contrainte de clé étrangère 
            // puis la colonne pour éviter les erreurs SQL
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};