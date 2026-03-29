<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@smartbizmanager.com'],
            [
                'role'         => 'company',
                'company_name' => 'Demo Entreprise',
                'phone'        => '+33 6 12 34 56 78',
                'niche'        => 'Agence marketing',
                'description'  => 'Agence marketing B2B spécialisée dans le digital. Clients PME, ton professionnel et accessible. Nous sommes flexibles sur les tarifs pour les clients sérieux.',
                'password'     => Hash::make('Demo@2025!'),
            ]
        );

        $this->command->info('Compte démo créé : demo@smartbizmanager.com / Demo@2025!');
    }
}
