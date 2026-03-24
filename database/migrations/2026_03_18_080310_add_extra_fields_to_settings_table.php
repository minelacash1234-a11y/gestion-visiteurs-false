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
        Schema::table('settings', function (Blueprint $table) {
            // Ajout de la colonne 'type' juste après la valeur
            if (!Schema::hasColumn('settings', 'type')) {
                $table->string('type')->default('string')->after('value')
                      ->comment('Type de donnée : string, boolean, integer, json, time');
            }

            // Ajout de la colonne 'group' pour organiser les paramètres (ex: 'horaires', 'design')
            if (!Schema::hasColumn('settings', 'group')) {
                $table->string('group')->nullable()->after('type');
            }

            // Ajout d'un label lisible pour l'humain (ex: "Heure d'ouverture")
            if (!Schema::hasColumn('settings', 'label')) {
                $table->string('label')->nullable()->after('group');
            }

            // Ajout d'une description pour expliquer à quoi sert le paramètre
            if (!Schema::hasColumn('settings', 'description')) {
                $table->text('description')->nullable()->after('label');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['type', 'group', 'label', 'description']);
        });
    }
};