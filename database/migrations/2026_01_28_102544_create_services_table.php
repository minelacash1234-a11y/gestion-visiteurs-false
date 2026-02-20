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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            
            // Relation avec la Direction
            $table->foreignId('direction_id')->constrained()->onDelete('cascade');
            
            // Relation avec l'Agent (Chef de Service)
            // C'est cet agent qui recevra rendez_vous_notification.blade.php [cite: 2026-02-09]
            $table->foreignId('agent_id')->constrained('agents')->onDelete('cascade');

            $table->string('nom')->unique(); // ex: Service Informatique
            $table->string('code')->nullable(); // ex: SERV-INFO
            $table->text('description')->nullable();
            $table->boolean('est_actif')->default(true);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('services');
        Schema::enableForeignKeyConstraints();
    }
};