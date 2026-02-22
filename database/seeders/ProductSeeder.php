<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Beard Foam',
                'description' => 'Espuma para barba con fijación ligera.',
                'price' => 378,
                'image_url' => 'ImagenesBARBE/images.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Pomade Firme',
                'description' => 'Pomada de arcilla para textura.',
                'price' => 345,
                'image_url' => 'ImagenesBARBE/imagen2.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Daily Conditioner',
                'description' => 'Acondicionador diario para cabello.',
                'price' => 475,
                'image_url' => 'ImagenesBARBE/image3.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Gift Card',
                'description' => 'Certificado regalo para servicios.',
                'price' => 800,
                'image_url' => 'ImagenesBARBE/images.jpg',
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
