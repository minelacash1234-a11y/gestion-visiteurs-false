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
        Schema::table('salles', function (Blueprint $table) {
            // On vérifie si la colonne n'existe pas déjà avant de l'ajouter
            if (!Schema::hasColumn('salles', 'places_occupees')) {
                $table->integer('places_occupees')
                      ->default(0)
                      ->after('capacite')
                      ->comment('Nombre actuel de personnes dans la salle');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            if (Schema::hasColumn('salles', 'places_occupees')) {
                $table->dropColumn('places_occupees');
            }
        });
    }
};