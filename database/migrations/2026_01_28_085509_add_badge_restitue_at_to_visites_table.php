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
        Schema::table('visites', function (Blueprint $table) {
            // 1. Alerte de restitution des badges
            if (!Schema::hasColumn('visites', 'badge_restitue_at')) {
                $table->timestamp('badge_restitue_at')->nullable()->after('heure_sortie');
            }

            // 2. Calcul des retards de sortie (C'est elle qui posait problème !)
            if (!Schema::hasColumn('visites', 'heure_sortie_prevue')) {
                $table->timestamp('heure_sortie_prevue')->nullable()->after('heure_entree');
            }

            // 3. Statistiques par service
            if (!Schema::hasColumn('visites', 'service_id')) {
                $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            // On vérifie l'existence avant de supprimer pour éviter les erreurs inverse
            if (Schema::hasColumn('visites', 'service_id')) {
                $table->dropForeign(['service_id']);
                $table->dropColumn('service_id');
            }
            
            if (Schema::hasColumn('visites', 'badge_restitue_at')) {
                $table->dropColumn('badge_restitue_at');
            }

            if (Schema::hasColumn('visites', 'heure_sortie_prevue')) {
                $table->dropColumn('heure_sortie_prevue');
            }
        });
    }
};