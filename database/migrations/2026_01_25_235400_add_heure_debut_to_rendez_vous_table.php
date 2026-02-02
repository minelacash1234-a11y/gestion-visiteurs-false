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
            // On vérifie si la colonne n'existe pas déjà par sécurité
            if (!Schema::hasColumn('rendez_vous', 'heure_debut')) {
                $table->time('heure_debut')
                      ->after('date_rendez_vous')
                      ->comment('Heure prévue du début du rendez-vous');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            if (Schema::hasColumn('rendez_vous', 'heure_debut')) {
                $table->dropColumn('heure_debut');
            }
        });
    }
};