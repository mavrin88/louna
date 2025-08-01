<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Building::query()->delete();

        Building::create([
            'address' => 'г. Москва, ул. Ленина 1, офис 3',
            'latitude' => 55.7558,
            'longitude' => 37.6176,
        ]);

        Building::create([
            'address' => 'г. Санкт-Петербург, Невский проспект 10',
            'latitude' => 59.9343,
            'longitude' => 30.3351,
        ]);
    }
}
