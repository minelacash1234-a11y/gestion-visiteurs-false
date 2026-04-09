<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration.
     * Ajoute la colonne agent_id avec une contrainte de clé étrangère.
     */
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // 1. Création de la colonne après 'user_id'
            // unsignedBigInteger est nécessaire pour correspondre à l'ID de la table agents
            $table->unsignedBigInteger('agent_id')->after('user_id')->nullable();

            // 2. Définition de la contrainte de clé étrangère
            // On lie la colonne à la table 'agents'
            $table->foreign('agent_id')
                  ->references('id')
                  ->on('agents')
                  ->onDelete('cascade'); // Si l'agent est supprimé, sa réservation l'est aussi
        });
    }

    /**
     * Annuler la migration (Rollback).
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // 1. Supprimer d'abord la contrainte de clé étrangère
            $table->dropForeign(['agent_id']);

            // 2. Supprimer la colonne
            $table->dropColumn('agent_id');
        });
    }
};