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
        Schema::table('agents', function (Blueprint $table) {
            // Ajout de la colonne 'statut' si elle n'existe pas
            if (!Schema::hasColumn('agents', 'statut')) {
                $table->string('statut')->default('Actif')->after('role');
            }

            // Ajout de la colonne 'disponible' si elle n'existe pas
            if (!Schema::hasColumn('agents', 'disponible')) {
                $table->boolean('disponible')->default(true)->after('statut');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            // Suppression des colonnes lors du rollback
            $table->dropColumn(['statut', 'disponible']);
        });
    }
};