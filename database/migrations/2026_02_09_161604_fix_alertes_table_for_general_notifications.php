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
        Schema::table('alertes', function (Blueprint $table) {
            // 1. Rend visite_id optionnel pour les alertes globales (climatisation, etc.)
            $table->unsignedBigInteger('visite_id')->nullable()->change();
            
            // 2. Rend 'message' nullable pour éviter l'erreur 1364
            // On utilise text pour permettre des descriptions longues
            $table->text('message')->nullable()->change();

            // 3. Sécurité : On s'assure que les colonnes titre/description existent
            // au cas où votre contrôleur les utilise encore.
            if (!Schema::hasColumn('alertes', 'titre')) {
                $table->string('titre')->nullable()->after('id');
            }
            if (!Schema::hasColumn('alertes', 'description')) {
                $table->text('description')->nullable()->after('titre');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            $table->unsignedBigInteger('visite_id')->nullable(false)->change();
            $table->text('message')->nullable(false)->change();
        });
    }
};