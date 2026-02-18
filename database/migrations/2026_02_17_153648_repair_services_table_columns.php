<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Ajout de direction_id si absent
            if (!Schema::hasColumn('services', 'direction_id')) {
                $table->foreignId('direction_id')->after('id')->nullable()->constrained('directions')->onDelete('cascade');
            }

            // Ajout des infos du Chef de Service si absentes
            if (!Schema::hasColumn('services', 'chef_service_nom')) {
                $table->string('chef_service_nom')->after('nom')->nullable();
            }

            if (!Schema::hasColumn('services', 'chef_service_email')) {
                // Email crucial pour rendez_vous_notification.blade.php [cite: 2026-02-09]
                $table->string('chef_service_email')->after('chef_service_nom')->nullable();
            }

            if (!Schema::hasColumn('services', 'chef_service_telephone')) {
                $table->string('chef_service_telephone')->after('chef_service_email')->nullable();
            }

            // Ajout de la localisation si absente
            if (!Schema::hasColumn('services', 'bureau_nom')) {
                $table->string('bureau_nom')->after('chef_service_telephone')->nullable();
            }

            if (!Schema::hasColumn('services', 'etage')) {
                $table->string('etage')->after('bureau_nom')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Pas de suppression pour éviter de casser la table existante
    }
};