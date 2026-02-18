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
        // 1. On vérifie si la table existe PHYSIQUEMENT dans MySQL
        if (!Schema::hasTable('directions')) {
            Schema::create('directions', function (Blueprint $table) {
                $table->id();
                // Assurez-vous que la table 'entites' existe avant celle-ci
                $table->foreignId('entite_id')->constrained('entites')->onDelete('cascade');
                $table->string('nom'); 
                
                // Infos du Chef de Direction
                $table->string('chef_direction_nom')->nullable();
                // Utile pour envoyer rendez_vous_notification.blade.php [cite: 2026-02-09]
                $table->string('chef_direction_email')->nullable(); 
                $table->string('chef_direction_telephone')->nullable();
                
                // Localisation
                $table->string('bureau_nom')->nullable();
                $table->string('etage')->nullable();
                
                $table->timestamps();
            });
        } 
        else {
            /* * 2. Cas particulier : La table existe déjà mais Laravel veut l'exécuter.
             * On insère manuellement l'enregistrement dans la table 'migrations' 
             * pour dire à Laravel : "C'est bon, c'est déjà fait".
             */
            $migrationName = '2026_02_17_122350_create_directions_table';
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
        Schema::dropIfExists('directions');
    }
};