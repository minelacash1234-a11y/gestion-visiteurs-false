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
            // 1. Matricule (Crucial pour l'identification)
            if (!Schema::hasColumn('agents', 'matricule')) {
                $table->string('matricule')->unique()->after('id')->comment('Matricule unique de l\'agent');
            }

            // 2. Photo (Pour l'affichage dans le répertoire)
            if (!Schema::hasColumn('agents', 'photo')) {
                $table->string('photo')->nullable()->after('email');
            }

            // 3. Rôle (Pour les permissions)
            if (!Schema::hasColumn('agents', 'role')) {
                $table->string('role')->default('Personnel')->after('photo');
            }

            // 4. Statut (L'origine de votre erreur 1054)
            if (!Schema::hasColumn('agents', 'statut')) {
                $table->string('statut')->default('Actif')->after('role');
            }

            // 5. User ID (Lien avec le compte de connexion)
            if (!Schema::hasColumn('agents', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('salle_id')->constrained()->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            // Suppression sécurisée des colonnes
            $columns = ['matricule', 'photo', 'role', 'statut', 'user_id'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('agents', $column)) {
                    // Si c'est une clé étrangère, il faut d'abord supprimer la contrainte
                    if ($column === 'user_id') {
                        $table->dropForeign(['user_id']);
                    }
                    $table->dropColumn($column);
                }
            }
        });
    }
};