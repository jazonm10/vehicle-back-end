<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call(UserPermissionSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(ThemeSeeder::class);
        $this->call(KitListStatusSeeder::class);
        $this->call(ProductSeeder::class);

        $this->call(KitListItemStatusSeeder::class);
        $this->call(KitItemSerialNumberStatusSeeder::class);
        $this->call(ManufacturingOrderStatusSeeder::class);
        $this->call(ManufacturingOrderHeaderStatusSeeder::class);
        $this->call(ManufacturingOrderSegmentStatusSeeder::class);
        $this->call(ManufacturingOrderStationStatusSeeder::class);
        $this->call(ManufacturingOrderProcessStatusSeeder::class);
        $this->call(ManufacturingOrderProcessTypeSeeder::class);

        $this->call(ManufacturingOrderProcessCheckListStatusSeeder::class);

        $this->call(KitListReceivedStatusSeeder::class);
        $this->call(KitListReceivedItemStatusSeeder::class);

        $this->call(LicenseSeeder::class);

        $this->call(ProductItemsSeeder::class);
        $this->call(ProductStatusSeeder::class);

        $this->call(EmployeeSeeder::class);


    }
}
