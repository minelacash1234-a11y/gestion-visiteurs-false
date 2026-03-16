<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. On crée la nouvelle colonne 'status'
            // On la place après 'role' pour garder une structure propre
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status', 20)->default('inactif')->after('role');
            }
        });

        // 2. Migration des données (Logique métier)
        // Si vous aviez des 'is_active' à 1 (true), on les passe en 'actif'
        if (Schema::hasColumn('users', 'is_active')) {
            DB::table('users')->where('is_active', true)->update(['status' => 'actif']);
            DB::table('users')->where('is_active', false)->update(['status' => 'inactif']);

            // 3. Suppression de l'ancienne colonne devenue inutile
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // On fait le chemin inverse en cas de rollback
            $table->boolean('is_active')->default(false)->after('role');
        });

        DB::table('users')->where('status', 'actif')->update(['is_active' => true]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};