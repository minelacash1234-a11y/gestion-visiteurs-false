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
        Schema::table('rendez_vous', function (Blueprint $table) {
            // On vérifie d'abord si l'ancienne colonne existe pour éviter les erreurs
            // Remplacez 'date_prevue' par le nom actuel qui est dans votre base (ex: 'date_visite')
            if (Schema::hasColumn('rendez_vous', 'date_prevue')) {
                $table->renameColumn('date_prevue', 'date_rdv');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            if (Schema::hasColumn('rendez_vous', 'date_rdv')) {
                $table->renameColumn('date_rdv', 'date_prevue');
            }
        });
    }
};