<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smartbizmanager.com'],
            [
                'role'     => 'admin',
                'name'     => 'Administrateur',
                'password' => Hash::make('Admin@2025!'),
            ]
        );

        $this->command->info('Admin créé : admin@smartbizmanager.com / Admin@2025!');
    }
}
