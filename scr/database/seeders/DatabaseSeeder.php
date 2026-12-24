<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DemoUsersSeeder::class,
            CatalogSeeder::class,
            ScheduleSeeder::class,
            SampleAppointmentsSeeder::class,
        ]);
    }
}
