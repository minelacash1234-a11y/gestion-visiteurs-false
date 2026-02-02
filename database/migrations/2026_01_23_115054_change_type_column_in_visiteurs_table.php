<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visiteurs', function (Blueprint $table) {
            // On transforme la colonne en simple string pour accepter n'importe quel type
            // ou on élargit l'ENUM. Le plus simple est le string :
            $table->string('type')->change();
        });
    }

    public function down(): void
    {
        Schema::table('visiteurs', function (Blueprint $table) {
            // En cas de retour en arrière
            $table->enum('type', ['externe', 'interne'])->change();
        });
    }
};