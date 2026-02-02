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
        Schema::table('visites', function (Blueprint $table) {
            // 1. On ajoute la colonne après 'visiteur_id'
            // constrained('users') indique que la colonne pointe vers l'id de la table users
            // onDelete('cascade') supprime les visites si l'utilisateur est supprimé
            $table->foreignId('user_id')
                  ->after('visiteur_id')
                  ->nullable() 
                  ->constrained('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // 1. On supprime d'abord la contrainte de clé étrangère
            $table->dropForeign(['user_id']);
            
            // 2. On supprime ensuite la colonne
            $table->dropColumn('user_id');
        });
    }
};