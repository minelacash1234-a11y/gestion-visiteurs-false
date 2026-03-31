<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // 1️⃣ IDENTITÉ DU SYSTÈME
            ['key' => 'app_name', 'value' => 'FCPB-Gestion', 'group' => 'identity', 'type' => 'text', 'label' => 'Nom de l\'application', 'description' => 'Nom affiché dans l\'interface.'],
            ['key' => 'app_slogan', 'value' => 'Système de Gestion des Visiteurs', 'group' => 'identity', 'type' => 'text', 'label' => 'Slogan du système', 'description' => 'Accroche sous le logo.'],
            ['key' => 'inst_name', 'value' => 'FCPB', 'group' => 'identity', 'type' => 'text', 'label' => 'Nom de l\'institution', 'description' => 'Nom officiel de l\'organisation.'],
            ['key' => 'inst_address', 'value' => 'Ouagadougou, Burkina Faso', 'group' => 'identity', 'type' => 'text', 'label' => 'Adresse', 'description' => 'Adresse physique du siège.'],
            ['key' => 'inst_email', 'value' => 'contact@fcpb.bf', 'group' => 'identity', 'type' => 'text', 'label' => 'Email institution', 'description' => 'Email de contact officiel.'],

            // 🎨 2️⃣ APPARENCE
            ['key' => 'primary_color', 'value' => '#2d8a42', 'group' => 'design', 'type' => 'color', 'label' => 'Couleur principale', 'description' => 'Vert institutionnel FCPB.'],
            ['key' => 'secondary_color', 'value' => '#ffffff', 'group' => 'design', 'type' => 'color', 'label' => 'Couleur secondaire', 'description' => 'Couleur de contraste (Blanc).'],
            ['key' => 'footer_text', 'value' => '© 2026 FCPB - Tous droits réservés', 'group' => 'design', 'type' => 'text', 'label' => 'Texte du pied de page', 'description' => 'Mention légale en bas de page.'],

            // 📧 3️⃣ COMMUNICATION
            ['key' => 'enable_notifications', 'value' => '1', 'group' => 'communication', 'type' => 'boolean', 'label' => 'Activer notifications', 'description' => 'Activer les alertes globales.'],
            ['key' => 'smtp_host', 'value' => 'smtp.gmail.com', 'group' => 'communication', 'type' => 'text', 'label' => 'SMTP Host', 'description' => 'Serveur d\'envoi de mails.'],
            ['key' => 'sms_api_key', 'value' => '', 'group' => 'communication', 'type' => 'text', 'label' => 'Clé API SMS', 'description' => 'Clé pour l\'envoi des SMS.'],

            // 🕒 4️⃣ HORAIRES & ACCÈS (Règles FCPB)
            ['key' => 'start_hour', 'value' => '08:00', 'group' => 'security', 'type' => 'time', 'label' => 'Heure d\'ouverture', 'description' => 'Début de prise en charge des visiteurs.'],
            ['key' => 'end_hour', 'value' => '16:00', 'group' => 'security', 'type' => 'time', 'label' => 'Heure de fermeture', 'description' => 'Fin des entrées.'],
            ['key' => 'pause_start', 'value' => '12:30', 'group' => 'security', 'type' => 'time', 'label' => 'Début pause', 'description' => 'Fermeture méridienne.'],
            ['key' => 'pause_end', 'value' => '13:30', 'group' => 'security', 'type' => 'time', 'label' => 'Fin pause', 'description' => 'Reprise du service.'],
            ['key' => 'block_weekend', 'value' => '1', 'group' => 'security', 'type' => 'boolean', 'label' => 'Bloquer week-end', 'description' => 'Empêcher les visites les samedis et dimanches.'],

            // 🔐 5️⃣ SÉCURITÉ SYSTÈME
            ['key' => 'max_login_attempts', 'value' => '5', 'group' => 'system_secure', 'type' => 'integer', 'label' => 'Tentatives de connexion', 'description' => 'Nombre d\'échecs avant blocage.'],
            ['key' => 'session_lifetime', 'value' => '120', 'group' => 'system_secure', 'type' => 'integer', 'label' => 'Durée session (min)', 'description' => 'Déconnexion automatique après inactivité.'],

            // 👥 6️⃣ PARAMÈTRES VISITEURS
            ['key' => 'photo_required', 'value' => '1', 'group' => 'visiteurs', 'type' => 'boolean', 'label' => 'Photo obligatoire', 'description' => 'Exiger une capture caméra.'],
            ['key' => 'id_required', 'value' => '1', 'group' => 'visiteurs', 'type' => 'boolean', 'label' => 'Pièce d\'identité obligatoire', 'description' => 'Le numéro de pièce devient requis.'],

            // 🪪 7️⃣ PARAMÈTRES BADGES
            ['key' => 'auto_badge_gen', 'value' => '1', 'group' => 'badge', 'type' => 'boolean', 'label' => 'Génération automatique', 'description' => 'Créer le badge dès l\'arrivée.'],
            ['key' => 'badge_prefix', 'value' => 'FCPB-', 'group' => 'badge', 'type' => 'text', 'label' => 'Format numéro badge', 'description' => 'Préfixe de numérotation.'],
            ['key' => 'badge_qr_enabled', 'value' => '1', 'group' => 'badge', 'type' => 'boolean', 'label' => 'QR Code badge', 'description' => 'Inclure un QR Code sur le badge.'],

            // 🏢 8️⃣ PARAMÈTRES AGENTS
            ['key' => 'agent_required', 'value' => '1', 'group' => 'agents', 'type' => 'boolean', 'label' => 'Agent obligatoire', 'description' => 'Impossible de créer une visite sans agent hôte.'],

            // 📊 9️⃣ RAPPORTS & STATISTIQUES
            ['key' => 'auto_report_gen', 'value' => '1', 'group' => 'reports', 'type' => 'boolean', 'label' => 'Génération rapports', 'description' => 'Générer les stats automatiquement.'],

            // 📷 🔟 PARAMÈTRES PHOTO
            ['key' => 'camera_enabled', 'value' => '1', 'group' => 'photo', 'type' => 'boolean', 'label' => 'Activer caméra', 'description' => 'Autoriser l\'usage de la webcam.'],
            ['key' => 'max_photo_size', 'value' => '2048', 'group' => 'photo', 'type' => 'integer', 'label' => 'Taille max photo (KB)', 'description' => 'Poids maximum de l\'image.'],

            // 💾 11️⃣ SAUVEGARDE SYSTÈME
            ['key' => 'auto_backup', 'value' => '1', 'group' => 'backup', 'type' => 'boolean', 'label' => 'Sauvegarde automatique', 'description' => 'Lancer des backups réguliers.'],

            // 🛠 12️⃣ MAINTENANCE SYSTÈME
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'maintenance', 'type' => 'boolean', 'label' => 'Mode maintenance', 'description' => 'Rendre le système inaccessible.'],
            ['key' => 'system_version', 'value' => '2.0.1', 'group' => 'maintenance', 'type' => 'text', 'label' => 'Version système', 'description' => 'Numéro de build actuel.'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']], 
                $setting
            );
        }
    }
}