<?php

namespace Database\Seeders;

use App\Models\Haircut;
use Illuminate\Database\Seeder;

class HaircutSeeder extends Seeder
{
    public function run(): void
    {
        $haircuts = [
            [
                'name' => 'Fade bajo',
                'style' => 'Fade',
                'description' => 'Desvanecido suave con acabado natural.',
                'image_url' => 'ImagenesBARBE/corte1.jpg',
                'price' => 100.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Fade medio',
                'style' => 'Fade',
                'description' => 'Transición media con líneas limpias.',
                'image_url' => 'ImagenesBARBE/corte5.jpg',
                'price' => 125.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Corte clásico',
                'style' => 'Clásico',
                'description' => 'Elegancia atemporal con volumen controlado.',
                'image_url' => 'ImagenesBARBE/corte2.jpg',
                'price' => 110.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Crop texturizado',
                'style' => 'Textura',
                'description' => 'Capas cortas y textura definida.',
                'image_url' => 'ImagenesBARBE/corte3.jpg',
                'price' => 120.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Pompadour',
                'style' => 'Volumen',
                'description' => 'Volumen frontal con laterales pulidos.',
                'image_url' => 'ImagenesBARBE/corte6.jpg',
                'price' => 130.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Buzz moderno',
                'style' => 'Minimal',
                'description' => 'Corte corto uniforme y limpio.',
                'image_url' => 'ImagenesBARBE/corte1.jpg',
                'price' => 100.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Side part',
                'style' => 'Clásico',
                'description' => 'Raya lateral con acabado prolijo.',
                'image_url' => 'ImagenesBARBE/corte7.jpg',
                'price' => 110.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Undercut',
                'style' => 'Contraste',
                'description' => 'Laterales rebajados y parte superior marcada.',
                'image_url' => 'ImagenesBARBE/corte8.jpg',
                'price' => 140.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'French crop',
                'style' => 'Moderno',
                'description' => 'Flequillo corto y textura frontal.',
                'image_url' => 'ImagenesBARBE/corte9.jpg',
                'price' => 120.00,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Ivy league',
                'style' => 'Clásico',
                'description' => 'Acabado sobrio con estilo ejecutivo.',
                'image_url' => 'ImagenesBARBE/corte10.jpg',
                'price' => 135.00,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($haircuts as $haircut) {
            Haircut::create($haircut);
        }
    }
}
