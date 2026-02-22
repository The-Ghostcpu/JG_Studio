<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barber;

class BarberSeeder extends Seeder
{
    public function run(): void
    {
        $barbers = [
            [
                'name' => 'Luis Herrera',
                'bio' => 'Especialista en barba clásica y fades modernos.',
                'phone' => '55 4001 0101',
                'email' => 'luis@lienzo.test',
                'is_active' => true,
            ],
            [
                'name' => 'Marco Alvarez',
                'bio' => 'Cortes ejecutivos y estilo urbano.',
                'phone' => '55 4001 0102',
                'email' => 'marco@lienzo.test',
                'is_active' => true,
            ],
            [
                'name' => 'Diego Mora',
                'bio' => 'Detalles finos y asesoría de imagen.',
                'phone' => '55 4001 0103',
                'email' => 'diego@lienzo.test',
                'is_active' => true,
            ],
        ];

        foreach ($barbers as $barber) {
            Barber::create($barber);
        }
    }
}