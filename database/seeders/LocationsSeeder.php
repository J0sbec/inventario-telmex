<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationsSeeder extends Seeder
{
   public function run()
    {
        $locations = [
            ['nombre' => 'GALERÍA', 'piso' => '1'],
            ['nombre' => 'PASILLO ACADÉMICO', 'piso' => '1'],
            ['nombre' => 'BODEGA 2', 'piso' => '1'],
            ['nombre' => 'INEA', 'piso' => '1'],
            ['nombre' => 'AULA 10 CONSULTORIO', 'piso' => '1'],
            ['nombre' => 'BIBLIOTECA VIRTUAL', 'piso' => '1'],
            ['nombre' => 'AULA 12', 'piso' => '1'],
            ['nombre' => 'CECAP AULA 5', 'piso' => '1'],
            ['nombre' => 'DIRECCIÓN ACADÉMICA OFICINA 1', 'piso' => '1'],
            ['nombre' => 'DIRECCIÓN DE INNOVACIÓN', 'piso' => '1'],
            ['nombre' => 'VESTÍBULO DIRECCIÓN ACADÉMICA', 'piso' => '1'],
            ['nombre' => 'AULA 3', 'piso' => '1'],
            ['nombre' => 'AULA 4', 'piso' => '1'],
            ['nombre' => 'AULA 5', 'piso' => '1'],
            ['nombre' => 'AULA 8', 'piso' => '1'],
            ['nombre' => 'AULA 9', 'piso' => '1'],
            ['nombre' => 'AULA 2', 'piso' => '1'],
            ['nombre' => 'INEA AULA 11', 'piso' => '1'],
            ['nombre' => 'INEA CÓMODA', 'piso' => '1'],
            ['nombre' => 'CÓMODA INEA', 'piso' => '1'],
            ['nombre' => 'BODEGA 1', 'piso' => '1'],
            ['nombre' => 'BODEGA INNOVACIÓN', 'piso' => '1'],
            ['nombre' => 'RECEPCIÓN', 'piso' => 'PB'],
            ['nombre' => 'RECEPCIONES SEGUNDO PISO', 'piso' => '2'],
            ['nombre' => 'RECEPCIONES DE PB', 'piso' => 'PB'],
            ['nombre' => 'BODEGA PLANTA BAJA AL LADO DE CAJA NEGRA', 'piso' => 'PB'],
            ['nombre' => 'SÓTANO MANTENIMIENTO', 'piso' => '1'],
            ['nombre' => 'OFICINA SISTEMAS', 'piso' => '1'],
            ['nombre' => 'CECAP PASILLO', 'piso' => '1'],
            ['nombre' => 'COMISIONADO DE BIENESTAR PASILLO PISO', 'piso' => '2'],
            ['nombre' => 'AULA 11 INEA', 'piso' => '1'],
            ['nombre' => 'CECAP AULA 10', 'piso' => '1'],
            ['nombre' => 'RECEPCIÓN PB', 'piso' => 'PB'],
            ['nombre' => 'DIRECCIÓN ACADÉMICA OFICINA 2', 'piso' => '1'],
            ['nombre' => 'DIRECCIÓN ACADÉMICA', 'piso' => '1'],
            ['nombre' => 'DIRECCIÓN ACADÉMICA PASILLO OFICINA 3', 'piso' => '1'],
            ['nombre' => 'BODEGA LIMPIEZA', 'piso' => '1'],

            


        ];

        foreach ($locations as $loc) {
            DB::table('locations')->insert([
                'nombre' => $loc['nombre'],
                'piso' => $loc['piso'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
