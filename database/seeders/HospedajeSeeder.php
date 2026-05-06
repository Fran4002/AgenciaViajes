<?php

namespace Database\Seeders;

use App\Models\Hospedaje;
use Illuminate\Database\Seeder;

class HospedajeSeeder extends Seeder
{
    /**
     * Seed hospedajes for admin validation and test bookings.
     */
    public function run(): void
    {
        $hospedajes = [
            ['nombre' => 'Hotel Aurora', 'direccion' => 'Av. Reforma 500', 'capacidad' => 80, 'tipo' => Hospedaje::TIPO_HOTEL],
            ['nombre' => 'Hostal Sol', 'direccion' => 'Calle 10 #45-22', 'capacidad' => 30, 'tipo' => Hospedaje::TIPO_HOSTAL],
            ['nombre' => 'Casa Marina', 'direccion' => 'Paseo del Malecon 11', 'capacidad' => 12, 'tipo' => Hospedaje::TIPO_CASA],
            ['nombre' => 'Hotel Pacifico', 'direccion' => 'Blvd. Costero 202', 'capacidad' => 120, 'tipo' => Hospedaje::TIPO_HOTEL],
            ['nombre' => 'Hostal Centro', 'direccion' => 'Jiron Libertad 99', 'capacidad' => 24, 'tipo' => Hospedaje::TIPO_HOSTAL],
        ];

        foreach ($hospedajes as $hospedaje) {
            Hospedaje::query()->updateOrCreate(
                ['nombre' => $hospedaje['nombre'], 'direccion' => $hospedaje['direccion']],
                ['capacidad' => $hospedaje['capacidad'], 'tipo' => $hospedaje['tipo']]
            );
        }
    }
}
