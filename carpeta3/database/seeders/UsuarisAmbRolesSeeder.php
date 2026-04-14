<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarisAmbRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'sergiLR',
                'email' => 'sergilr@lloguerlopez.net',
                'role' => 'gestor',
                'password' => Hash::make('Sergi123!'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'aleixHR',
                'email' => 'aleixhr@lloguerlopez.com',
                'role' => 'consultor',
                'password' => Hash::make('Aleix123!'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
