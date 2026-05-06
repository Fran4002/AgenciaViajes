<?php

namespace Database\Seeders;

use App\Models\Transporte;
use Illuminate\Database\Seeder;

class TransporteSeeder extends Seeder
{
    /**
     * Seed transportes for trip simulation.
     */
    public function run(): void
    {
        $transportes = [
            ['tipo' => Transporte::TIPO_CAMION_URBANO, 'placa' => 'BUS-1042', 'capacidad' => 40],
            ['tipo' => Transporte::TIPO_CAMION_URBANO, 'placa' => 'BUS-2371', 'capacidad' => 52],
            ['tipo' => Transporte::TIPO_AVION, 'placa' => 'AIR-901', 'capacidad' => 120],
            ['tipo' => Transporte::TIPO_AVION, 'placa' => 'AIR-778', 'capacidad' => 180],
            ['tipo' => Transporte::TIPO_AVION, 'placa' => 'AIR-615', 'capacidad' => 98],
        ];

        foreach ($transportes as $transporte) {
            Transporte::query()->updateOrCreate(
                ['placa' => $transporte['placa']],
                ['tipo' => $transporte['tipo'], 'capacidad' => $transporte['capacidad']]
            );
        }
    }
}
