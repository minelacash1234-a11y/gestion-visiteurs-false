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
            // 1. Ajout de la colonne 'notes' (celle qui cause l'erreur actuelle)
            if (!Schema::hasColumn('rendez_vous', 'notes')) {
                $table->text('notes')->nullable()->after('salle_bureau');
            }

            // 2. Ajout de 'qr_code_path' pour le stockage du QR Code généré
            if (!Schema::hasColumn('rendez_vous', 'qr_code_path')) {
                $table->string('qr_code_path')->nullable()->after('statut');
            }

            // 3. Ajout de 'badge_numero' pour lier le badge physique
            if (!Schema::hasColumn('rendez_vous', 'badge_numero')) {
                $table->string('badge_numero')->nullable()->after('qr_code_path');
            }

            // 4. Ajout de 'date_entree' pour l'horodatage du Check-in
            if (!Schema::hasColumn('rendez_vous', 'date_entree')) {
                $table->datetime('date_entree')->nullable()->after('badge_numero');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            $table->dropColumn([
                'notes', 
                'qr_code_path', 
                'badge_numero', 
                'date_entree'
            ]);
        });
    }
};