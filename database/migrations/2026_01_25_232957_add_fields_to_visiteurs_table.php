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
        Schema::table('visiteurs', function (Blueprint $table) {
            // On vérifie chaque colonne individuellement pour éviter les plantages SQL
            
            if (!Schema::hasColumn('visiteurs', 'sexe')) {
                $table->enum('sexe', ['M', 'F'])->nullable()->after('prenom');
            }

            if (!Schema::hasColumn('visiteurs', 'email')) {
                $table->string('email')->nullable()->after('telephone');
            }

            if (!Schema::hasColumn('visiteurs', 'type_visiteur')) {
                $table->enum('type_visiteur', ['Interne', 'Externe'])->default('Externe')->after('numero_piece');
            }

            if (!Schema::hasColumn('visiteurs', 'organisation')) {
                $table->string('organisation')->nullable()->comment('Entreprise ou structure')->after('type_visiteur');
            }

            if (!Schema::hasColumn('visiteurs', 'photo')) {
                $table->string('photo')->nullable()->comment('Chemin vers la photo du visage')->after('organisation');
            }

            if (!Schema::hasColumn('visiteurs', 'est_bloque')) {
                $table->boolean('est_bloque')->default(false)->comment('Liste noire');
            }

            if (!Schema::hasColumn('visiteurs', 'scan_piece_identite')) {
                $table->string('scan_piece_identite')->nullable()->after('photo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visiteurs', function (Blueprint $table) {
            // Lors du rollback, on vérifie aussi pour éviter des erreurs si les colonnes manquent
            $columns = [
                'sexe', 'email', 'type_visiteur', 'organisation', 
                'photo', 'est_bloque', 'scan_piece_identite'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('visiteurs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};