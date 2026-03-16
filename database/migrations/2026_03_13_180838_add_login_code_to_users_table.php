<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * * Ajout des colonnes pour la double authentification par email.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Le code à 6 chiffres (string au cas où il y aurait un 0 au début)
            // 'after' permet de placer la colonne proprement après le mot de passe
            $table->string('login_code', 6)
                  ->nullable()
                  ->after('password')
                  ->comment('Code de vérification 2FA envoyé par mail');

            // Date d'expiration du code
            $table->timestamp('login_code_expires_at')
                  ->nullable()
                  ->after('login_code');

            // Indexation pour des performances de recherche optimales
            $table->index(['login_code'], 'idx_users_2fa_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // On supprime l'index avant la colonne par bonne pratique
            $table->dropIndex('idx_users_2fa_code');
            $table->dropColumn(['login_code', 'login_code_expires_at']);
        });
    }
};