<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // Ajout des colonnes pour la gestion pro (3.1 à 3.4)
            if (!Schema::hasColumn('visites', 'statut')) {
                $table->string('statut')->default('En cours')->after('id');
            }
            if (!Schema::hasColumn('visites', 'code_visite')) {
                $table->string('code_visite')->unique()->nullable()->after('statut');
            }
            if (!Schema::hasColumn('visites', 'heure_sortie_prevue')) {
                $table->dateTime('heure_sortie_prevue')->nullable();
            }
            if (!Schema::hasColumn('visites', 'heure_sortie_reelle')) {
                $table->dateTime('heure_sortie_reelle')->nullable();
            }
            if (!Schema::hasColumn('visites', 'badge_id')) {
                $table->string('badge_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            $table->dropColumn(['statut', 'code_visite', 'heure_sortie_prevue', 'heure_sortie_reelle', 'badge_id']);
        });
    }
};