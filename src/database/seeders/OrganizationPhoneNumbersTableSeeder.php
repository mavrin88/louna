<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationPhoneNumber;
use Illuminate\Database\Seeder;

class OrganizationPhoneNumbersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OrganizationPhoneNumber::query()->delete();

        $org1 = Organization::where('name', 'ООО "Рога и Копыта"')->first();
        $org2 = Organization::where('name', 'Авто-Мир')->first();
        $org3 = Organization::where('name', 'Молочные продукты')->first();

        OrganizationPhoneNumber::insert([
            ['organization_id' => $org1->id, 'phone_number' => '2-222-222'],
            ['organization_id' => $org1->id, 'phone_number' => '3-333-333'],
            ['organization_id' => $org1->id, 'phone_number' => '8-923-666-13-13'],

            ['organization_id' => $org2->id, 'phone_number' => '8-800-555-35-35'],

            ['organization_id' => $org3->id, 'phone_number' => '8-900-123-45-67'],
        ]);
    }
}
