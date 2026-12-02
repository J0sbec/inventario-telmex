<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarcasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $marcas = [
            'NINTENDO', 'STEREN', 'SONY', 'MICROSOFT', 'LEXMARK',
            'OKI', 'APPLE', 'LEGO', 'LANIX', 'COMPAQ',
            'ASUS', 'HP', 'LG', 'CISCO','ACER', 'SIN MARCA'
        ];

        foreach ($marcas as $nombre) {
            DB::table('marcas')->insert([
                'nombre' => strtolower($nombre) === 'sin marca' ? 'sin marca' : ucfirst(strtolower($nombre)),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
