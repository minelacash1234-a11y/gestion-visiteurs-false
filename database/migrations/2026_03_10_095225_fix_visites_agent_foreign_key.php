<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. On nettoie les anciennes contraintes de manière "brute" pour éviter les erreurs 1091
        // On essaie de supprimer la clé, si elle n'existe pas, MySQL passera à la suite grâce au try/catch logic
        try {
            DB::statement("ALTER TABLE visites DROP FOREIGN KEY IF EXISTS visites_agent_id_foreign");
        } catch (\Exception $e) {
            // Silence si la clé n'existe pas
        }

        // 2. ÉTAPE CRUCIALE : On nettoie les données orphelines (ID qui ne sont pas dans la table agents)
        // Cela évite l'erreur 1452 (Integrity constraint violation)
        DB::statement("UPDATE visites SET agent_id = NULL WHERE agent_id NOT IN (SELECT id FROM agents)");

        // 3. On applique enfin la bonne contrainte
        Schema::table('visites', function (Blueprint $table) {
            $table->foreign('agent_id')
                  ->references('id')
                  ->on('agents')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            $table->dropForeign(['agent_id']);
        });
    }
};