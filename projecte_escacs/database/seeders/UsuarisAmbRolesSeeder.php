<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarisAmbRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::table('users')->insert([
            [
                'name' => 'marcESCACS',
                'email' => 'marc@escacs.cat',
                'role' => 'gestor',
                'password' => \Illuminate\Support\Facades\Hash::make('MarcEscacs2025!'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'andresESCACS',
                'email' => 'andres@escacs.cat',
                'role' => 'consultor',
                'password' => \Illuminate\Support\Facades\Hash::make('AndresEscacs2025!'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
