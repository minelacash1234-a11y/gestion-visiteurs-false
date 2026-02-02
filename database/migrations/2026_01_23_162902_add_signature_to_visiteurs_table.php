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
            // Si la colonne existe déjà, on la modifie, sinon on la crée
            if (Schema::hasColumn('visiteurs', 'signature')) {
                $table->longText('signature')->nullable()->change();
            } else {
                // On utilise longText pour stocker le dessin de la signature (Base64)
                $table->longText('signature')->nullable()->after('photo');
            }
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        if (Schema::hasColumn('visiteurs', 'signature')) {
            Schema::table('visiteurs', function (Blueprint $table) {
                $table->dropColumn('signature');
            });
        }
    }
};