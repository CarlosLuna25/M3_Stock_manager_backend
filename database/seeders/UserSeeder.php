<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);
        User::create([
            'name' => 'Encargado',
            'email' => 'encargado@encargado.com',
            'password' => Hash::make('encargado123'),
            'role' => 'encargado',
            'is_active' => true,
        ]);
        User::create([
            'name' => 'Operador',
            'email' => 'operador@operador.com',
            'password' => Hash::make('operador123'),
            'role' => 'operador',
            'is_active' => true,
        ]);
    }
}
