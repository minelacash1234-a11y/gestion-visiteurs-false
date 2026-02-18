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
        Schema::table('services', function (Blueprint $table) {
            // On vérifie si la colonne n'existe pas déjà avant de l'ajouter
            if (!Schema::hasColumn('services', 'direction_id')) {
                $table->foreignId('direction_id')
                      ->after('id') // Placement propre après l'ID
                      ->nullable() // Nullable pour ne pas bloquer si vous avez déjà des services créés
                      ->constrained('directions')
                      ->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Suppression de la clé étrangère et de la colonne
            if (Schema::hasColumn('services', 'direction_id')) {
                $table->dropForeign(['direction_id']);
                $table->dropColumn('direction_id');
            }
        });
    }
};