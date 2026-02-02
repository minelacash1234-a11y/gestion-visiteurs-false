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
            // On modifie la colonne pour qu'elle accepte les valeurs NULL
            $table->string('service_visite')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // On revient à l'état initial (obligatoire) si on annule la migration
            $table->string('service_visite')->nullable(false)->change();
        });
    }
};