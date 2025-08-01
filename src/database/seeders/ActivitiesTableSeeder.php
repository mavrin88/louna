<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Activity::query()->delete();

        // Корневые виды деятельности
        $food = Activity::create(['name' => 'Еда']);
        $auto = Activity::create(['name' => 'Автомобили']);

        // Вложенные виды деятельности "Еда"
        $meat = Activity::create(['name' => 'Мясная продукция']);
        $meat->appendToNode($food)->save();

        $dairy = Activity::create(['name' => 'Молочная продукция']);
        $dairy->appendToNode($food)->save();

        // Вложенные виды деятельности "Автомобили"
        $cargo = Activity::create(['name' => 'Грузовые']);
        $cargo->appendToNode($auto)->save();

        $passenger = Activity::create(['name' => 'Легковые']);
        $passenger->appendToNode($auto)->save();

        $parts = Activity::create(['name' => 'Запчасти']);
        $parts->appendToNode($passenger)->save();

        $accessories = Activity::create(['name' => 'Аксессуары']);
        $accessories->appendToNode($passenger)->save();
    }
}
