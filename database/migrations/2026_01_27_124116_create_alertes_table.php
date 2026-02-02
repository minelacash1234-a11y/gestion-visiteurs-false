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
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            
            // Relation avec la visite concernée (clé étrangère)
            $table->foreignId('visite_id')
                  ->constrained('visites')
                  ->onDelete('cascade');
            
            // Informations sur l'incident
            $table->string('type'); // ex: 'Depassement_Temps', 'Intrusion', 'Badge_Perdu'
            $table->string('priorite')->default('moyen'); // 'faible', 'moyen', 'critique'
            $table->text('message'); // Description textuelle de l'alerte
            $table->string('statut')->default('active'); // 'active', 'resolue', 'ignoree'
            
            // Traçabilité de l'intervention (Audit Trail)
            $table->text('commentaire_action')->nullable(); // Ce que l'agent a fait
            $table->foreignId('resolu_par')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');
            $table->timestamp('date_resolution')->nullable();
            
            $table->timestamps();

            // Indexation pour des recherches ultra-rapides sur le tableau de bord
            $table->index(['statut', 'priorite']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};