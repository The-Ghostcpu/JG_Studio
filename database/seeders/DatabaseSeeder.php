<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            BarberSeeder::class,
            ServiceSeeder::class,
            BarberServiceSeeder::class,
            HaircutSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
