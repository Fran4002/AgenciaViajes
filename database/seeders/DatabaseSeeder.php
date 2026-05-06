<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin',
            'role' => User::ROLE_ADMIN,
            'password' => bcrypt('password'),
        ]);

        User::query()->updateOrCreate([
            'email' => 'user@example.com',
        ], [
            'name' => 'User',
            'role' => User::ROLE_USER,
            'password' => bcrypt('password'),
        ]);

        foreach (range(1, 8) as $number) {
            User::query()->updateOrCreate([
                'email' => sprintf('cliente%d@example.com', $number),
            ], [
                'name' => sprintf('Cliente %d', $number),
                'role' => User::ROLE_USER,
                'password' => bcrypt('password'),
            ]);
        }

        $this->call([
            DestinoSeeder::class,
            TransporteSeeder::class,
            HospedajeSeeder::class,
            ViajeSeeder::class,
            ImagenSeeder::class,
        ]);
    }
}
