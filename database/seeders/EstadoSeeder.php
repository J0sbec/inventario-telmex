<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('estados')->insert([
            ['id' => 1, 'nombre' => 'BIEN'],
            ['id' => 2, 'nombre' => 'REGULAR'],
            ['id' => 3, 'nombre' => 'OBSOLETO'],
            ['id' => 4, 'nombre' => 'INCOMPLETO'],
            ['id' => 5, 'nombre' => 'NO SE PUEDE USAR'],
        ]);

    }
}
