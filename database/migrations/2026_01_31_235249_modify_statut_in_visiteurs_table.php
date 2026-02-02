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
        Schema::table('visiteurs', function (Blueprint $table) {
            // On s'assure que la colonne peut contenir le mot "bloque" (6 caractères)
            // On utilise string(20) pour avoir de la marge et on définit 'actif' par défaut.
            $table->string('statut', 20)->default('actif')->change();
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::table('visiteurs', function (Blueprint $table) {
            // On revient à l'état précédent (ajustez selon votre ancienne structure)
            $table->string('statut')->default('actif')->change();
        });
    }
};