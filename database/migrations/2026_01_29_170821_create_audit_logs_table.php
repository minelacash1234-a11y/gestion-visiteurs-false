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
        // On vérifie si la table existe déjà pour éviter l'erreur SQLSTATE[42S01]
        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                
                // L'utilisateur qui a fait l'action (nullable si action système ou user supprimé)
                $table->foreignId('user_id')
                      ->nullable()
                      ->constrained('users')
                      ->onDelete('set null');

                // Type d'action (ex: USER_CREATED, SETTING_UPDATED)
                $table->string('action')->index();

                // Polymorphisme : pour savoir quel modèle a été touché (Visiteur, User, etc.)
                $table->string('model_type')->nullable();
                $table->unsignedBigInteger('model_id')->nullable();

                // Données avant et après (format JSON pour la flexibilité)
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();

                // Sécurité et traçabilité technique
                $table->ipAddress('ip_address')->nullable();
                $table->text('user_agent')->nullable();

                $table->timestamps();

                // Index pour accélérer les recherches dans l'administration
                $table->index(['model_type', 'model_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};