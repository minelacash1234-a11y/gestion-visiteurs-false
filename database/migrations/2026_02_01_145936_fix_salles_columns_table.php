<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécutez la migration pour réparer la table 'salles'.
     */
    public function up(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            // 1. Nom de la salle (Unique)
            if (!Schema::hasColumn('salles', 'nom')) {
                $table->string('nom')->unique()->after('id');
            }

            // 2. Étage
            if (!Schema::hasColumn('salles', 'etage')) {
                $table->string('etage')->nullable()->after('nom');
            }

            // 3. Capacité totale
            if (!Schema::hasColumn('salles', 'capacite')) {
                $table->integer('capacite')->default(1)->after('etage');
            }

            // 4. PLACES OCCUPÉES (Indispensable pour vos calculs de stats)
            if (!Schema::hasColumn('salles', 'places_occupees')) {
                $table->integer('places_occupees')->default(0)->after('capacite');
            }

            // 5. Statut (Harmonisé avec 'Libre' par défaut)
            if (!Schema::hasColumn('salles', 'statut')) {
                $table->string('statut')->default('Libre')->index()->after('places_occupees');
            }
        });
    }

    /**
     * Annulez les modifications (Rollback).
     */
    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->dropColumn(['nom', 'etage', 'capacite', 'places_occupees', 'statut']);
        });
    }
};