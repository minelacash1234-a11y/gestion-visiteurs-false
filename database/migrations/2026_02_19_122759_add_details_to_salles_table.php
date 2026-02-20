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
        Schema::table('salles', function (Blueprint $table) {
            // Ajout du type d'espace (Requis pour la validation.in)
            if (!Schema::hasColumn('salles', 'type')) {
                $table->string('type')->default('Bureau')->after('nom');
            }

            // Ajout de la localisation
            if (!Schema::hasColumn('salles', 'batiment')) {
                $table->string('batiment')->nullable()->after('type');
            }

            if (!Schema::hasColumn('salles', 'etage')) {
                $table->string('etage')->nullable()->after('batiment');
            }

            // Ajout des capacités et seuils de sécurité
            if (!Schema::hasColumn('salles', 'capacite')) {
                $table->integer('capacite')->default(1)->after('etage');
            }

            if (!Schema::hasColumn('salles', 'capacite_max')) {
                $table->integer('capacite_max')->default(1)->after('capacite');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->dropColumn([
                'type', 
                'batiment', 
                'etage', 
                'capacite', 
                'capacite_max'
            ]);
        });
    }
};