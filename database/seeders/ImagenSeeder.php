<?php

namespace Database\Seeders;

use App\Models\Destino;
use App\Models\Hospedaje;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImagenSeeder extends Seeder
{
    /**
     * Seed polymorphic images for destinos and hospedajes.
     */
    public function run(): void
    {
        $destinos = Destino::query()->orderBy('id')->take(4)->get();
        $hospedajes = Hospedaje::query()->orderBy('id')->take(4)->get();

        foreach ($destinos as $index => $destino) {
            DB::table('imagenes')->updateOrInsert(
                [
                    'imageable_type' => Destino::class,
                    'imageable_id' => $destino->id,
                    'orden' => 1,
                ],
                [
                    'path' => sprintf('seed/destinos/destino-%d.jpg', $index + 1),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        foreach ($hospedajes as $index => $hospedaje) {
            DB::table('imagenes')->updateOrInsert(
                [
                    'imageable_type' => Hospedaje::class,
                    'imageable_id' => $hospedaje->id,
                    'orden' => 1,
                ],
                [
                    'path' => sprintf('seed/hospedajes/hospedaje-%d.jpg', $index + 1),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
