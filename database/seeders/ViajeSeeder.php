<?php

namespace Database\Seeders;

use App\Models\Destino;
use App\Models\Hospedaje;
use App\Models\Transporte;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ViajeSeeder extends Seeder
{
    /**
     * Seed viajes linked to existing users and catalogs.
     */
    public function run(): void
    {
        $users = User::query()
            ->where('role', User::ROLE_USER)
            ->orderBy('id')
            ->get();
        $destinos = Destino::query()->orderBy('id')->get();
        $transportes = Transporte::query()->orderBy('id')->get();
        $hospedajes = Hospedaje::query()->orderBy('id')->get();

        if ($users->isEmpty() || $destinos->isEmpty() || $transportes->isEmpty() || $hospedajes->isEmpty()) {
            return;
        }

        $baseDate = Carbon::today()->addWeek();

        foreach ($users->values() as $index => $user) {
            $destino = $destinos[$index % $destinos->count()];
            $transporte = $transportes[$index % $transportes->count()];
            $hospedaje = $hospedajes[$index % $hospedajes->count()];

            $inicio = $baseDate->copy()->addDays($index * 3);
            $fin = $inicio->copy()->addDays(($index % 4) + 2);

            DB::table('viajes')->updateOrInsert(
                [
                    'user_id' => $user->id,
                    'destino_id' => $destino->id,
                    'inicio' => $inicio->toDateString(),
                ],
                [
                    'transporte_id' => $transporte->id,
                    'hospedaje_id' => $hospedaje->id,
                    'fin' => $fin->toDateString(),
                    'tipo' => $index % 2 === 0 ? 'normal' : 'redondo',
                    'subtotal' => (string) (1400 + ($index * 175)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
