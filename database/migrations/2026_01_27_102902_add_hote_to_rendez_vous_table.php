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
        Schema::table('rendez_vous', function (Blueprint $table) {
            // Ajout du nom de l'hôte en texte libre après l'ID utilisateur
            if (!Schema::hasColumn('rendez_vous', 'hote')) {
                $table->string('hote')->nullable()->after('user_id')->comment('Nom saisi manuellement');
            }

            // Ajout du type de pièce (utile pour le badge et le check-in)
            if (!Schema::hasColumn('rendez_vous', 'type_piece')) {
                $table->string('type_piece')->nullable()->after('badge_numero');
            }

            // Mise en conformité des colonnes de temps (DateTime au lieu de Time seul)
            if (!Schema::hasColumn('rendez_vous', 'date_entree')) {
                $table->dateTime('date_entree')->nullable()->after('statut');
            }

            if (!Schema::hasColumn('rendez_vous', 'date_sortie')) {
                $table->dateTime('date_sortie')->nullable()->after('date_entree');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            $table->dropColumn(['hote', 'type_piece', 'date_entree', 'date_sortie']);
        });
    }
};