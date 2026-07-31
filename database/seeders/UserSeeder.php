<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'username' => 'admin',
            'email' => 'admin@taller.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Mecánico',
            'username' => 'mecanico',
            'email' => 'mecanico@taller.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Recepcionista',
            'username' => 'recepcionista',
            'email' => 'recepcionista@taller.com',
            'password' => Hash::make('password123'),
        ]);
    }
}