<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@jantipark.com'],
            [
                'name' => 'Pengelola Janti Park',
                'password' => Hash::make('jantipark123'),
            ]
        );

        $this->call([
            CategorySeeder::class,
            ZoneSeeder::class,
            FacilitySeeder::class,
        ]);
    }
}
