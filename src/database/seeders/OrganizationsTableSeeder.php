<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Building;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::query()->delete();

        $building1 = Building::first(); // Москва
        $building2 = Building::skip(1)->first(); // СПб

        $food = Activity::where('name', 'Еда')->first();
        $meat = Activity::where('name', 'Мясная продукция')->first();
        $dairy = Activity::where('name', 'Молочная продукция')->first();
        $auto = Activity::where('name', 'Автомобили')->first();

        // Создаем организации
        $org1 = Organization::create([
            'name' => 'ООО "Рога и Копыта"',
            'building_id' => $building1->id,
        ]);

        $org1->activities()->attach([$meat->id, $dairy->id]);

        $org2 = Organization::create([
            'name' => 'Авто-Мир',
            'building_id' => $building2->id,
        ]);

        $org2->activities()->attach([$auto->id]);

        $org3 = Organization::create([
            'name' => 'Молочные продукты',
            'building_id' => $building1->id,
        ]);

        $org3->activities()->attach([$dairy->id]);
    }
}
