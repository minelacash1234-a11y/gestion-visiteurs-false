<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajout du champ rôle à la table users
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', [
                'admin',
                'agent',
                'responsable'
            ])
            ->default('agent')
            ->after('password')
            ->comment('Rôle de l’utilisateur dans le système');
        });
    }

    /**
     * Suppression du champ rôle
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
