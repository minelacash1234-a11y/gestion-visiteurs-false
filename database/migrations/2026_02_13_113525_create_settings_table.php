<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label')->nullable(); // Ex: "Nom de l'institution"
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, boolean, image, color, time, etc.
            $table->string('group')->default('general'); // identity, design, security, etc.
            $table->text('description')->nullable(); // Petit texte d'aide sous le champ
            $table->timestamps();
        });

        $now = now();
        $settings = [
            // 1. IDENTITÉ
            ['key' => 'app_name', 'label' => 'Nom de l\'application', 'value' => 'FCPB-Gestion', 'type' => 'text', 'group' => 'identity', 'description' => 'Nom affiché dans le navigateur.'],
            ['key' => 'inst_name', 'label' => 'Nom de l\'institution', 'value' => 'FCPB', 'type' => 'text', 'group' => 'identity', 'description' => 'Nom officiel de votre organisation.'],
            ['key' => 'app_logo', 'label' => 'Logo du système', 'value' => 'branding/default-logo.png', 'type' => 'image', 'group' => 'identity', 'description' => 'Logo principal (Header).'],
            
            // 2. APPARENCE (Design)
            ['key' => 'primary_color', 'label' => 'Couleur principale', 'value' => '#2d8a42', 'type' => 'color', 'group' => 'design', 'description' => 'Vert institutionnel.'],
            ['key' => 'secondary_color', 'label' => 'Couleur secondaire', 'value' => '#ffffff', 'type' => 'color', 'group' => 'design', 'description' => 'Blanc de contraste.'],
            ['key' => 'footer_text', 'label' => 'Texte du pied de page', 'value' => '© 2026 FCPB - Tous droits réservés', 'type' => 'text', 'group' => 'design', 'description' => 'Texte affiché en bas de page.'],

            // 3. COMMUNICATION
            ['key' => 'enable_notifications', 'label' => 'Activer notifications', 'value' => '1', 'type' => 'boolean', 'group' => 'communication', 'description' => 'Activer/Désactiver les alertes système.'],
            ['key' => 'smtp_host', 'label' => 'Hôte SMTP', 'value' => 'smtp.gmail.com', 'type' => 'text', 'group' => 'communication', 'description' => 'Serveur d\'envoi d\'emails.'],

            // 4. HORAIRES & ACCÈS (Règles FCPB)
            ['key' => 'start_hour', 'label' => 'Heure d\'ouverture', 'value' => '08:00', 'type' => 'time', 'group' => 'security', 'description' => 'Heure de début de service.'],
            ['key' => 'end_hour', 'label' => 'Heure de fermeture', 'value' => '16:00', 'type' => 'time', 'group' => 'security', 'description' => 'Heure de fin de service.'],
            ['key' => 'pause_start', 'label' => 'Début pause', 'value' => '12:30', 'type' => 'time', 'group' => 'security', 'description' => 'Heure de fermeture méridienne.'],
            ['key' => 'pause_end', 'label' => 'Fin pause', 'value' => '13:30', 'type' => 'time', 'group' => 'security', 'description' => 'Heure de reprise.'],
            ['key' => 'block_weekend', 'label' => 'Bloquer le week-end', 'value' => '1', 'type' => 'boolean', 'group' => 'security', 'description' => 'Empêcher les visites les Samedi et Dimanche.'],

            // 6. PARAMÈTRES VISITEURS
            ['key' => 'photo_required', 'label' => 'Photo obligatoire', 'value' => '1', 'type' => 'boolean', 'group' => 'visiteurs', 'description' => 'Prendre une photo du visiteur à l\'arrivée.'],
            ['key' => 'id_required', 'label' => 'Pièce d\'identité obligatoire', 'value' => '1', 'type' => 'boolean', 'group' => 'visiteurs', 'description' => 'Exiger le numéro de CNIB ou passeport.'],

            // 7. PARAMÈTRES BADGES
            ['key' => 'auto_badge_gen', 'label' => 'Génération automatique', 'value' => '1', 'type' => 'boolean', 'group' => 'badge', 'description' => 'Générer le badge dès la validation.'],
            ['key' => 'badge_qr_code', 'label' => 'QR Code badge', 'value' => '1', 'type' => 'boolean', 'group' => 'badge', 'description' => 'Inclure un QR Code pour le scan de sortie.'],

            // 12. MAINTENANCE
            ['key' => 'maintenance_mode', 'label' => 'Mode maintenance', 'value' => '0', 'type' => 'boolean', 'group' => 'maintenance', 'description' => 'Rendre le site inaccessible pour travaux.'],
            ['key' => 'system_version', 'label' => 'Version système', 'value' => '2.0.1', 'type' => 'text', 'group' => 'maintenance', 'description' => 'Numéro de version actuel.'],
        ];

        foreach ($settings as $setting) {
            $setting['created_at'] = $now;
            $setting['updated_at'] = $now;
            DB::table('settings')->insert($setting);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};