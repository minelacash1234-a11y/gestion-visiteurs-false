<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Badge;
use Illuminate\Support\Facades\DB;

class BadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Nettoyer la table pour éviter les doublons lors des tests
        // Désactive temporairement les contraintes de clés étrangères pour le truncate
        Schema::disableForeignKeyConstraints();
        Badge::truncate();
        Schema::enableForeignKeyConstraints();

        // 2. Création de badges "Visiteurs" (Standard)
        for ($i = 1; $i <= 10; $i++) {
            Badge::create([
                'code'   => 'VST-' . str_pad($i, 3, '0', STR_PAD_LEFT), // ex: VST-001
                'type'   => 'Visiteur',
                'statut' => 'disponible'
            ]);
        }

        // 3. Création de badges "Prestataires" (Spécialisés)
        for ($i = 1; $i <= 3; $i++) {
            Badge::create([
                'code'   => 'PRST-' . str_pad($i, 2, '0', STR_PAD_LEFT), // ex: PRST-01
                'type'   => 'Prestataire',
                'statut' => 'disponible'
            ]);
        }

        // 4. Ajout de quelques badges avec des états spécifiques pour les tests de l'interface
        Badge::create([
            'code'   => 'BDG-LOST-01',
            'type'   => 'Visiteur',
            'statut' => 'perdu'
        ]);

        Badge::create([
            'code'   => 'BDG-OUT-01',
            'type'   => 'Visiteur',
            'statut' => 'defectueux'
        ]);
    }
}