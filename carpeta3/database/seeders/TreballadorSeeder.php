<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;

class TreballadorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Exemple d'inserció o d'ús de factories per a empreses / treballadors
        
        DB::table('empresas')->insert([
            'nom_empresa' => 'Empresa de Prova SA',
            'nif_cif' => 'A12345678',
            'adreca' => 'Carrer Fals 123',
            'ciutat' => 'Barcelona',
            'codi_postal' => 8000,
            'provincia' => 'Barcelona',
            'nombre_cotxes' => 10,
            'telefon' => '931234567',
            'correu_electronic' => 'contacte@empresaprova.com',
            'data_creacio' => '2023-01-01',
            'persona_contacte' => 'Joan Pérez',
            'valoracio' => 4.5,
            'activa' => true,
            'tipus_empresa' => 'nacional',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
