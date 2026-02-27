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
        // 1. Vérification si la table existe déjà physiquement
        if (!Schema::hasTable('entites')) {
            Schema::create('entites', function (Blueprint $table) {
                // L'ID auto-incrémenté garantit que la numérotation commence à 1 [cite: 2026-01-31]
                $table->id(); 
                $table->string('nom'); // ex: Agence Principale, Siège
                $table->string('adresse')->nullable();
                $table->timestamps();
            });
        } 
        else {
            /* * 2. Synchronisation manuelle :
             * Si la table existe déjà, on informe Laravel que cette migration est faite 
             * pour qu'il passe à la suivante sans erreur.
             */
            $migrationName = '2026_02_17_122350_create_entites_table';
            $exists = DB::table('migrations')->where('migration', $migrationName)->exists();
            
            if (!$exists) {
                DB::table('migrations')->insert([
                    'migration' => $migrationName,
                    'batch' => DB::table('migrations')->max('batch') + 1
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entites');
    }
};