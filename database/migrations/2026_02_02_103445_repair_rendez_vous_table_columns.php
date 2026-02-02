<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            // Ajout des colonnes manquantes avec vérification d'existence
            if (!Schema::hasColumn('rendez_vous', 'nom_hote')) {
                $table->string('nom_hote')->after('visiteur_id')->nullable();
            }
            if (!Schema::hasColumn('rendez_vous', 'email_hote')) {
                $table->string('email_hote')->after('nom_hote')->nullable();
            }
            if (!Schema::hasColumn('rendez_vous', 'priorite')) {
                $table->string('priorite')->default('Normale')->after('heure_debut');
            }
            if (!Schema::hasColumn('rendez_vous', 'batiment')) {
                $table->string('batiment')->nullable()->after('priorite');
            }
            if (!Schema::hasColumn('rendez_vous', 'salle_bureau')) {
                $table->string('salle_bureau')->nullable()->after('batiment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            $table->dropColumn(['nom_hote', 'email_hote', 'priorite', 'batiment', 'salle_bureau']);
        });
    }
};