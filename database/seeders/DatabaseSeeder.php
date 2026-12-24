<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SystemSettingsSeeder::class,
            MasterLookupSeeder::class,
            WinWinDatabaseSeeder::class,
            CostTemplateSeeder::class,
            BoqRateSeeder::class,
            PropertyAdSeeder::class,
            RebsErpSeeder::class,
            StaffHrSeeder::class,
        ]);
    }
}
