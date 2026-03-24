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
            // On vérifie si la colonne n'existe pas déjà pour éviter les erreurs
            if (!Schema::hasColumn('salles', 'capacite_max')) {
                $table->integer('capacite_max')->default(1)->after('capacite');
            }
            
            if (!Schema::hasColumn('salles', 'places_occupees')) {
                $table->integer('places_occupees')->default(0)->after('capacite_max');
            }
            
            if (!Schema::hasColumn('salles', 'statut_manuel')) {
                // 'Auto' par défaut pour laisser l'automate gérer les couleurs
                $table->string('statut_manuel')->default('Auto')->after('statut');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->dropColumn(['capacite_max', 'places_occupees', 'statut_manuel']);
        });
    }
};