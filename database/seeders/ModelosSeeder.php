<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModelosSeeder extends Seeder
{
    public function run()
    {
        // Asegúrate de que los id_marca coincidan con los ya insertados.
        $modelos = [
            ['nombre' => 'AA'],
            ['nombre' => 'CRG-805'],
            ['nombre' => '208-150'],
            ['nombre' => 'CENTR2880'],
            ['nombre' => 'ASPIREX1920'],
            ['nombre' => 'AX1920-MT20B'],
            ['nombre' => 'SK-9621'],
            ['nombre' => 'P206HV'],
            ['nombre' => 'WUP-011USA'],
            ['nombre' => 'WII U'],
            ['nombre' => 'CECH-ZCM1M'],
            ['nombre' => 'PSP3'],
            ['nombre' => 'X BOX 3060 KINECT'],
            ['nombre' => 'E260D'],
            ['nombre' => 'B410d'],
            ['nombre' => 'MC679E'],
            ['nombre' => '9797'],
            ['nombre' => 'K-800'],
            ['nombre' => '9580'],
            ['nombre' => 'NEURON LT'],
            ['nombre' => 'HPSKJET G2410'],
            ['nombre' => 'HPSKJET G2411'],
            ['nombre' => 'TF300T'],
            ['nombre' => '42CS568-UE'],
            ['nombre' => 'WUSB54GC'],
            ['nombre' => 'MACBOOKPRO'],
            ['nombre' => 'PRESARIOCQ42'],
            ['nombre' => 'PRESARIOCQ43'],
            ['nombre' => 'PRESARIOCQ44'],
            ['nombre' => 'PRESARIOCQ45'],
            ['nombre' => 'PRESARIOCQ46'],
            ['nombre' => 'PRESARIOCQ47'],
            ['nombre' => 'PRESARIOCQ48'],
            ['nombre' => 'PRESARIOCQ49'],
            ['nombre' => 'PRESARIOCQ50'],
            ['nombre' => 'PRESARIOCQ51'],
            ['nombre' => 'PRESARIOCQ52'],
            ['nombre' => 'PRESARIOCQ53'],
            ['nombre' => 'PRESARIOCQ54'],
            ['nombre' => '04 BDT LAP'],
            ['nombre' => 'sin modelo'],
            

        ];

        foreach ($modelos as $modelo) {
            DB::table('modelos')->insert([
                'nombre' => $modelo['nombre'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
