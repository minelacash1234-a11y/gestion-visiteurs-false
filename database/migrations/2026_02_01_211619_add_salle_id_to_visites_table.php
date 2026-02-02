<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration.
     */
    public function up(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // 1. On ajoute la colonne salle_id
            // nullable() : permet de ne pas bloquer les anciennes visites qui n'ont pas de salle
            // constrained('salles') : crée automatiquement le lien avec la table 'salles'
            // cascadeOnDelete() : ou setNullOnDelete() selon votre besoin
            $table->foreignId('salle_id')
                  ->after('visiteur_id') // Place la colonne après visiteur_id pour la lisibilité
                  ->nullable()
                  ->constrained('salles')
                  ->onDelete('set null');
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // 1. On supprime d'abord la contrainte de clé étrangère
            $table->dropForeign(['salle_id']);
            
            // 2. On supprime ensuite la colonne
            $table->dropColumn('salle_id');
        });
    }
};