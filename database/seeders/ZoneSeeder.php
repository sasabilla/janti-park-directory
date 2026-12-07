<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            [
                'name' => 'Zona Depan & Parkir',
                'slug' => 'zona-depan',
                'description' => 'Area pintu masuk utama, loket tiket, loket parkir, dan lahan parkir kendaraan roda dua maupun roda empat.',
            ],
            [
                'name' => 'Zona Tengah (Rekreasi Air)',
                'slug' => 'zona-tengah',
                'description' => 'Pusat wahana kolam renang anak, kolam terapi, ketchehan, sewa ban, serta gazebo santai keluarga.',
            ],
            [
                'name' => 'Zona Laguna & Kuliner',
                'slug' => 'zona-laguna',
                'description' => 'Area kolam laguna berpulau tengah, pendopo, warung makan, lesehan, musholla, dan fasilitas bilas.',
            ],
            [
                'name' => 'Zona Utara & Outbound',
                'slug' => 'zona-utara',
                'description' => 'Kawasan kolam renang dewasa, kolam ikan, area hijau outbound, taman seledri, camping ground, dan gedung serbaguna.',
            ],
        ];

        foreach ($zones as $zone) {
            Zone::updateOrCreate(['slug' => $zone['slug']], $zone);
        }
    }
}
