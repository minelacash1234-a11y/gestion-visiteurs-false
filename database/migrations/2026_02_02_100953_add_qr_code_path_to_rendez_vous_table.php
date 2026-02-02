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
        // Correction : Changement de $Schubert en $table
        Schema::table('rendez_vous', function (Blueprint $table) {
            
            // 1. Ajout du chemin vers l'image du QR Code
            $table->string('qr_code_path')->nullable()->after('statut');
            
            // 2. Ajout du numéro de badge (vérification de sécurité)
            if (!Schema::hasColumn('rendez_vous', 'badge_numero')) {
                $table->string('badge_numero')->nullable()->after('qr_code_path');
            }

            // 3. Ajout de la date d'entrée réelle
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
            // On vérifie l'existence avant de supprimer pour éviter les erreurs au rollback
            $columns = [];
            if (Schema::hasColumn('rendez_vous', 'qr_code_path')) $columns[] = 'qr_code_path';
            if (Schema::hasColumn('rendez_vous', 'badge_numero')) $columns[] = 'badge_numero';
            if (Schema::hasColumn('rendez_vous', 'date_entree')) $columns[] = 'date_entree';
            
            if (count($columns) > 0) {
                $table->dropColumn($columns);
            }
        });
    }
};