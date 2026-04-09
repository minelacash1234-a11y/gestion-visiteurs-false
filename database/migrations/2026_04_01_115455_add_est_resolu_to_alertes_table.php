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
            // Vérifie si 'est_resolu' existe avant de l'ajouter
            if (!Schema::hasColumn('alertes', 'est_resolu')) {
                $table->boolean('est_resolu')->default(false)->after('id');
            }

            // Vérifie si 'priorite' existe avant de l'ajouter pour éviter l'erreur SQLSTATE[42S21]
            if (!Schema::hasColumn('alertes', 'priorite')) {
                $table->integer('priorite')->default(0)->after('est_resolu');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            // Supprime les colonnes uniquement si elles existent
            $columns = [];
            
            if (Schema::hasColumn('alertes', 'est_resolu')) {
                $columns[] = 'est_resolu';
            }
            
            if (Schema::hasColumn('alertes', 'priorite')) {
                $columns[] = 'priorite';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};