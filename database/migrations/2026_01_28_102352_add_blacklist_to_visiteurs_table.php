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
            // On vérifie si la colonne n'existe pas déjà
            if (!Schema::hasColumn('visiteurs', 'est_blackliste')) {
                $table->boolean('est_blackliste')
                      ->default(false)
                      ->after('nom') // Vous pouvez changer 'nom' par une autre colonne existante (ex: 'email')
                      ->comment('Indique si le visiteur est interdit d\'accès');
            }

            // Optionnel : Ajouter une colonne pour le motif de la mise sur liste noire
            if (!Schema::hasColumn('visiteurs', 'motif_blacklist')) {
                $table->text('motif_blacklist')
                      ->nullable()
                      ->after('est_blackliste');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visiteurs', function (Blueprint $table) {
            $table->dropColumn(['est_blackliste', 'motif_blacklist']);
        });
    }
};