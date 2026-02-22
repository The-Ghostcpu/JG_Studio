<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barber;
use App\Models\Service;

class BarberServiceSeeder extends Seeder
{
    public function run(): void
    {
        $barbers = Barber::all();
        $services = Service::all();

        foreach ($barbers as $barber) {
            foreach ($services as $service) {
                $barber->services()->attach($service->id, [
                    'price_override' => null,
                    'duration_override' => null,
                ]);
            }
        }
    }
}