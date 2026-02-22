<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Corte clásico',
                'description' => 'Corte tradicional con acabado limpio.',
                'duration_minutes' => 30,
                'price' => 180,
                'is_active' => true,
            ],
            [
                'name' => 'Corte + barba',
                'description' => 'Corte completo con perfilado de barba.',
                'duration_minutes' => 50,
                'price' => 280,
                'is_active' => true,
            ],
            [
                'name' => 'Perfilado de barba',
                'description' => 'Diseño y limpieza de barba.',
                'duration_minutes' => 20,
                'price' => 120,
                'is_active' => true,
            ],
            [
                'name' => 'Tratamiento premium',
                'description' => 'Hidratación, masaje y acabado especial.',
                'duration_minutes' => 60,
                'price' => 350,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}