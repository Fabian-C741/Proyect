<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@tienda.com',
            'password' => bcrypt('admin123'),
            'is_admin' => true,
        ]);

        // Usuario cliente
        User::create([
            'name' => 'Juan Perez',
            'email' => 'juan@ejemplo.com',
            'password' => bcrypt('usuario123'),
            'is_admin' => false,
        ]);

        // Categorías
        $categorias = [
            ['name' => 'Electrónica'],
            ['name' => 'Ropa'],
            ['name' => 'Hogar'],
            ['name' => 'Deportes'],
        ];

        foreach ($categorias as $cat) {
            $category = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => "Productos de la categoría " . $cat['name'],
            ]);

            // Productos por categoría
            for ($i = 1; $i <= 5; $i++) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $cat['name'] . " Pro " . $i,
                    'slug' => Str::slug($cat['name'] . " Pro " . $i) . "-" . uniqid(),
                    'description' => "Descripción detallada del producto " . $cat['name'] . " " . $i . ". Calidad premium y garantizada.",
                    'price' => rand(1000, 50000),
                    'compare_price' => rand(0, 1) ? rand(55000, 70000) : null,
                    'stock' => rand(0, 20),
                    'featured' => (bool) rand(0, 1),
                    'active' => true,
                    'weight' => rand(1, 10) / 2,
                ]);
            }
        }

        // Zonas de Envío
        ShippingZone::create([
            'name' => 'CABA y GBA',
            'states' => 'CABA,Buenos Aires',
            'base_price' => 500,
            'price_per_kg' => 50,
            'min_days' => 1,
            'max_days' => 2,
        ]);

        ShippingZone::create([
            'name' => 'Resto del País',
            'base_price' => 1200,
            'price_per_kg' => 150,
            'min_days' => 3,
            'max_days' => 5,
        ]);
    }
}