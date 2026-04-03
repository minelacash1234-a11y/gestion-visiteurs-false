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
        Schema::table('alertes', function (Blueprint $table) {
            // Ajoute la colonne 'est_resolu' (booléen)
            // Par défaut à false (0), car une nouvelle alerte n'est pas résolue
            $table->boolean('est_resolu')->default(false)->after('id');

            // Ajoute la colonne 'priorite' (entier) pour le tri
            // Utilisée dans votre contrôleur : orderBy('priorite', 'desc')
            $table->integer('priorite')->default(0)->after('est_resolu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            // Permet de revenir en arrière si nécessaire
            $table->dropColumn(['est_resolu', 'priorite']);
        });
    }
};