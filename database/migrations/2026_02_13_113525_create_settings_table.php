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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->comment('Clé unique du paramètre');
            $table->text('value')->nullable()->comment('Valeur du paramètre');
            $table->string('group')->default('general')->comment('Groupe (design, securite, etc.)');
            $table->timestamps();
        });

        // INSERTION DES VALEURS PAR DÉFAUT (CONFIGURATION INITIALE FCPB)
        $initialSettings = [
            // Identité
            ['key' => 'app_name', 'value' => 'FCPB', 'group' => 'identity'],
            ['key' => 'app_slogan', 'value' => 'Système de Gestion des Visiteurs', 'group' => 'identity'],
            
            // Design
            ['key' => 'primary_color', 'value' => '#2d8a42', 'group' => 'design'],
            ['key' => 'secondary_color', 'value' => '#1e5e2d', 'group' => 'design'],
            
            // Sécurité & Horaires (Règles FCPB)
            ['key' => 'start_hour', 'value' => '08:00', 'group' => 'security'],
            ['key' => 'end_hour', 'value' => '16:00', 'group' => 'security'],
            ['key' => 'pause_start', 'value' => '12:30', 'group' => 'security'],
            ['key' => 'pause_end', 'value' => '13:30', 'group' => 'security'],
            
            // Communication
            ['key' => 'email_notifications', 'value' => '1', 'group' => 'communication'],
        ];

        DB::table('settings')->insert($initialSettings);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};