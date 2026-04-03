<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécutez la migration.
     * Ajoute les colonnes nécessaires au système d'audit FCPB.
     */
    public function up(): void
    {
        if (Schema::hasTable('audit_logs')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                // On vérifie si la colonne n'existe pas déjà pour éviter les erreurs
                if (!Schema::hasColumn('audit_logs', 'details')) {
                    $table->text('details')
                          ->nullable()
                          ->after('action')
                          ->comment('Description détaillée de l\'action effectuée');
                }

                // Optionnel : Ajout de colonnes de contexte si manquantes
                if (!Schema::hasColumn('audit_logs', 'ip_address')) {
                    $table->string('ip_address', 45)->nullable()->after('details');
                }

                if (!Schema::hasColumn('audit_logs', 'user_agent')) {
                    $table->text('user_agent')->nullable()->after('ip_address');
                }
            });
        }
    }

    /**
     * Annulez la migration.
     */
    public function down(): void
    {
        if (Schema::hasTable('audit_logs')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->dropColumn(['details', 'ip_address', 'user_agent']);
            });
        }
    }
};