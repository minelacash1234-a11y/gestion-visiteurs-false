<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // On définit l'email cible pour le compte administrateur
        $adminEmail = 'minelacash63@gmail.com';

        /**
         * Utilisation de updateOrCreate pour éviter l'erreur "Duplicate entry".
         * Correction : 'nom_complet' est remplacé par 'name' pour correspondre à la table SQL.
         */
        User::updateOrCreate(
            ['email' => $adminEmail], // Condition d'unicité
            [
                // CORRECTION : Utilisation de 'name' suite à l'erreur SQL constatée
                'name' => 'SONDE MOHAMED LAMINE', 
                
                // Hash::make est la méthode recommandée pour Laravel
                'password' => Hash::make('Admin@2026'), 
                
                // Champs spécifiques à votre projet FCPB
                'login_code' => '1234', 
                'status' => 'active', 
                'role' => 'admin',
            ]
        );

        // Message de confirmation dynamique dans le terminal
        $this->command->info('-----------------------------------------------');
        $this->command->info('Compte Administrateur FCPB synchronisé !');
        $this->command->info('Email : ' . $adminEmail);
        $this->command->info('Mot de passe : Admin@2026');
        $this->command->info('Rôle : Administrateur');
        $this->command->info('-----------------------------------------------');
    }
}