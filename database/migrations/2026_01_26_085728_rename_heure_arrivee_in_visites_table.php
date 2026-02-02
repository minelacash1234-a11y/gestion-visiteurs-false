<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute la migration pour renommer les colonnes.
     */
    public function up(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // Renommage des colonnes pour correspondre au Modèle et au Contrôleur
            $table->renameColumn('heure_arrivee', 'heure_entree');
            $table->renameColumn('heure_depart', 'heure_sortie');
        });
    }

    /**
     * Annule la migration (rollback).
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            $table->renameColumn('heure_entree', 'heure_arrivee');
            $table->renameColumn('heure_sortie', 'heure_depart');
        });
    }
};