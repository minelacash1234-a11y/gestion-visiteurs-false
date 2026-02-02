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
        Schema::table('rendez_vous', function (Blueprint $table) {
            // 1. La colonne date_prevue (Indispensable pour vos filtres actuels)
            if (!Schema::hasColumn('rendez_vous', 'date_prevue')) {
                $table->date('date_prevue')->after('visiteur_id')->nullable();
            }

            // 2. L'heure de début
            if (!Schema::hasColumn('rendez_vous', 'heure_debut')) {
                $table->time('heure_debut')->after('date_prevue')->nullable();
            }

            // 3. L'objet de la visite
            if (!Schema::hasColumn('rendez_vous', 'objet')) {
                $table->string('objet')->after('heure_debut')->nullable();
            }

            // 4. La priorité (souvent utilisée dans vos filtres)
            if (!Schema::hasColumn('rendez_vous', 'priorite')) {
                $table->string('priorite')->default('Normale')->after('objet');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            $table->dropColumn(['date_prevue', 'heure_debut', 'objet', 'priorite']);
        });
    }
};