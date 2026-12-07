<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Wahana Air & Rekreasi',
                'slug' => 'wahana-air',
                'color_hex' => '#0284C7',
                'icon_name' => 'waves',
                'sort_order' => 1,
            ],
            [
                'name' => 'Outbound & Area Hijau',
                'slug' => 'outbound-hijau',
                'color_hex' => '#16A34A',
                'icon_name' => 'trees',
                'sort_order' => 2,
            ],
            [
                'name' => 'Kuliner & Bersantai',
                'slug' => 'kuliner-santai',
                'color_hex' => '#EA580C',
                'icon_name' => 'utensils',
                'sort_order' => 3,
            ],
            [
                'name' => 'Fasilitas Umum & Ibadah',
                'slug' => 'fasilitas-umum',
                'color_hex' => '#4F46E5',
                'icon_name' => 'sparkles',
                'sort_order' => 4,
            ],
            [
                'name' => 'Akses, Layanan & Pengelola',
                'slug' => 'akses-layanan',
                'color_hex' => '#0D9488',
                'icon_name' => 'navigation',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
