<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['nom' => 'Accueil / Réception', 'code' => 'ACC', 'responsable' => 'Chef de Poste'],
            ['nom' => 'Direction Générale', 'code' => 'DG', 'responsable' => 'Directeur Général'],
            ['nom' => 'Ressources Humaines', 'code' => 'RH', 'responsable' => 'DRH'],
            ['nom' => 'Service Informatique', 'code' => 'IT', 'responsable' => 'Responsable SI'],
            ['nom' => 'Comptabilité', 'code' => 'COMPTA', 'responsable' => 'Chef Comptable'],
            ['nom' => 'Logistique', 'code' => 'LOG', 'responsable' => 'Gestionnaire'],
        ];

        foreach ($services as $service) {
            DB::table('services')->updateOrInsert(
                ['nom' => $service['nom']], // Si le nom existe déjà, on ne fait rien (évite les doublons)
                [
                    'code' => $service['code'],
                    'responsable' => $service['responsable'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}