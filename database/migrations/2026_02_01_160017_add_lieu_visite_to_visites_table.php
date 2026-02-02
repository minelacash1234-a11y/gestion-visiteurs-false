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
        if (Schema::hasTable('visites')) {
            Schema::table('visites', function (Blueprint $table) {
                // On vérifie si la colonne n'existe pas déjà avant de l'ajouter
                if (!Schema::hasColumn('visites', 'lieu_visite')) {
                    $table->string('lieu_visite')->nullable()->after('motif');
                }
                
                // Assurez-vous aussi que badge_id existe (indispensable pour notre contrôleur)
                if (!Schema::hasColumn('visites', 'badge_id')) {
                    $table->foreignId('badge_id')->nullable()->after('salle_id')->constrained('badges')->onDelete('set null');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            $table->dropColumn(['lieu_visite', 'badge_id']);
        });
    }
};