<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema; // CORRECTION ICI : backslash au lieu de parenthèses

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            // Ajoute la colonne password après l'email. 
            $table->string('password')->nullable()->after('email');
            
            // Si vous voulez aussi stocker le mot de passe lisible pour vos tests XAMPP
            // décommentez la ligne ci-dessous :
            // $table->string('temp_password_plain')->nullable()->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn(['password']);
        });
    }
};