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
            // On rend la colonne visite_id nullable pour permettre 
            // des alertes générales (Maintenance, Sécurité FCPB, etc.)
            $table->unsignedBigInteger('visite_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alertes', function (Blueprint $table) {
            // Retour à l'état initial si besoin (attention aux données nulles)
            $table->unsignedBigInteger('visite_id')->nullable(false)->change();
        });
    }
};