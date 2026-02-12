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
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            
            // L'utilisateur qui a effectué l'action (Admin ou Agent)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('set null');

            // Type d'événement : CRÉATION, MODIFICATION, SUPPRESSION
            $table->string('event');

            // Colonnes Polymorphiques : Type de modèle (ex: App\Models\Visiteur) et son ID
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id');

            // Stockage des données au format JSON pour la comparaison
            $table->json('old_values')->nullable(); // État avant modification
            $table->json('new_values')->nullable(); // État après modification

            // Informations de traçabilité réseau
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable(); // Navigateur et appareil utilisé

            $table->timestamps();
            
            // Indexation pour accélérer les recherches dans le journal d'audit
            $table->index(['auditable_type', 'auditable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};