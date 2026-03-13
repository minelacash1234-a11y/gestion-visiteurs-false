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
        Schema::table('evaluations', function (Blueprint $table) {
            // On vérifie si la colonne n'existe pas déjà pour éviter les crashs
            if (!Schema::hasColumn('evaluations', 'visite_id')) {
                $table->foreignId('visite_id')
                      ->after('id') // On la place juste après l'ID pour la clarté
                      ->constrained('visites') // Référence automatique à la table 'visites'
                      ->onDelete('cascade'); // Si on supprime la visite, l'évaluation part avec
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            // Suppression de la clé étrangère d'abord, puis de la colonne
            $table->dropForeign(['visite_id']);
            $table->dropColumn('visite_id');
        });
    }
};