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
            // 1. Vérifie et ajoute 'nom' (Unique pour éviter les doublons)
            if (!Schema::hasColumn('salles', 'nom')) {
                $table->string('nom')->unique()->after('id');
            }

            // 2. Vérifie et ajoute 'etage'
            if (!Schema::hasColumn('salles', 'etage')) {
                $table->string('etage')->nullable()->after('nom');
            }

            // 3. Vérifie et ajoute 'capacite'
            if (!Schema::hasColumn('salles', 'capacite')) {
                $table->integer('capacite')->default(0)->after('etage');
            }

            // 4. Vérifie et ajoute 'statut' (Crucial pour vos stats)
            if (!Schema::hasColumn('salles', 'statut')) {
                $table->string('statut')->default('disponible')->index()->after('capacite');
            }
        });
    }

    /**
     * Annulez les modifications (Rollback).
     */
    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $columns = [];
            
            if (Schema::hasColumn('salles', 'statut')) $columns[] = 'statut';
            if (Schema::hasColumn('salles', 'capacite')) $columns[] = 'capacite';
            if (Schema::hasColumn('salles', 'etage')) $columns[] = 'etage';
            if (Schema::hasColumn('salles', 'nom')) $columns[] = 'nom';

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};