<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute la migration pour renommer la colonne.
     */
    public function up(): void
    {
        Schema::table('badges', function (Blueprint $table) {
            // Renomme la colonne 'code' en 'code_badge'
            $table->renameColumn('code', 'code_badge');
        });
    }

    /**
     * Annule la migration (rollback).
     */
    public function down(): void
    {
        Schema::table('badges', function (Blueprint $table) {
            // Recommute vers l'ancien nom en cas de retour en arrière
            $table->renameColumn('code_badge', 'code');
        });
    }
};