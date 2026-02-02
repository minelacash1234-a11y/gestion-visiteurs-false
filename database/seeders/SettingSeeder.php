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
            // --- 8.1 PARAMÈTRES GÉNÉRAUX ---
            [
                'key'         => 'institution_name',
                'value'       => 'VisiPass Pro',
                'group'       => 'general',
                'type'        => 'string',
                'label'       => 'Nom de l\'institution',
                'description' => 'Le nom qui apparaîtra sur les rapports et l\'interface.'
            ],
            [
                'key'         => 'institution_logo',
                'value'       => '/images/logo-default.png',
                'group'       => 'general',
                'type'        => 'image',
                'label'       => 'Logo officiel',
                'description' => 'Logo utilisé pour les badges et les en-têtes.'
            ],
            [
                'key'         => 'timezone',
                'value'       => 'Africa/Abidjan',
                'group'       => 'general',
                'type'        => 'string',
                'label'       => 'Fuseau horaire',
                'description' => 'Réglage pour l\'horodatage précis des visites.'
            ],

            // --- 8.3 PARAMÈTRES VISITES ---
            [
                'key'         => 'visite_duree_max',
                'value'       => '180',
                'group'       => 'visite',
                'type'        => 'integer',
                'label'       => 'Durée maximale (minutes)',
                'description' => 'Déclenche une alerte si le visiteur dépasse ce temps.'
            ],
            [
                'key'         => 'visite_simultanee_max',
                'value'       => '50',
                'group'       => 'visite',
                'type'        => 'integer',
                'label'       => 'Capacité maximale',
                'description' => 'Nombre maximum de visiteurs autorisés simultanément sur le site.'
            ],

            // --- 8.4 PARAMÈTRES BADGES ---
            [
                'key'         => 'badge_qr_enabled',
                'value'       => '1',
                'group'       => 'badge',
                'type'        => 'boolean',
                'label'       => 'Activer QR Code',
                'description' => 'Générer automatiquement un QR Code sur chaque badge visiteur.'
            ],
            [
                'key'         => 'badge_prefix',
                'value'       => 'VISIT-',
                'group'       => 'badge',
                'type'        => 'string',
                'label'       => 'Préfixe des badges',
                'description' => 'Préfixe utilisé pour la numérotation automatique.'
            ],

            // --- 8.5 SÉCURITÉ ---
            [
                'key'         => 'audit_retention_days',
                'value'       => '90',
                'group'       => 'securite',
                'type'        => 'integer',
                'label'       => 'Rétention des logs (jours)',
                'description' => 'Durée de conservation des journaux d\'audit avant archivage.'
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']], // Condition d'unicité
                $setting                    // Données à mettre à jour ou créer
            );
        }
    }
}