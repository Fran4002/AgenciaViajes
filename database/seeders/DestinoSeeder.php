<?php

namespace Database\Seeders;

use App\Models\Destino;
use Illuminate\Database\Seeder;

class DestinoSeeder extends Seeder
{
    /**
     * Seed destinos for admin CRUD verification.
     */
    public function run(): void
    {
        $destinos = [
            ['nombre' => 'Centro Historico', 'ciudad' => 'Ciudad de Mexico', 'pais' => 'Mexico', 'direccion' => 'Av. Francisco I. Madero 1'],
            ['nombre' => 'Zona Hotelera', 'ciudad' => 'Cancun', 'pais' => 'Mexico', 'direccion' => 'Blvd. Kukulcan Km 9'],
            ['nombre' => 'Malecon 2000', 'ciudad' => 'Guayaquil', 'pais' => 'Ecuador', 'direccion' => 'Simon Bolivar y 9 de Octubre'],
            ['nombre' => 'Centro Colonial', 'ciudad' => 'Santo Domingo', 'pais' => 'Republica Dominicana', 'direccion' => 'Calle El Conde 45'],
            ['nombre' => 'Miraflores', 'ciudad' => 'Lima', 'pais' => 'Peru', 'direccion' => 'Av. Jose Larco 812'],
            ['nombre' => 'Casco Viejo', 'ciudad' => 'Panama', 'pais' => 'Panama', 'direccion' => 'Av. Central 101'],
        ];

        foreach ($destinos as $destino) {
            Destino::query()->firstOrCreate(
                [
                    'nombre' => $destino['nombre'],
                    'ciudad' => $destino['ciudad'],
                    'pais' => $destino['pais'],
                ],
                ['direccion' => $destino['direccion']]
            );
        }
    }
}
