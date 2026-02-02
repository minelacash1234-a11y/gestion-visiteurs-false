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
        // On vérifie d'abord si la colonne n'existe pas déjà pour éviter l'erreur SQL
        if (!Schema::hasColumn('visiteurs', 'sexe')) {
            Schema::table('visiteurs', function (Blueprint $table) {
                // Création de la colonne sexe après le prénom
                $table->char('sexe', 1)
                      ->after('prenom')
                      ->nullable()
                      ->comment('M: Masculin, F: Féminin');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('visiteurs', 'sexe')) {
            Schema::table('visiteurs', function (Blueprint $table) {
                $table->dropColumn('sexe');
            });
        }
    }
};