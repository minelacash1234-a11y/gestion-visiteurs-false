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
    Schema::table('agents', function (Blueprint $table) {
        // On lie l'agent à un service
        $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     */
 
};
