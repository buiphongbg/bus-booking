<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        //Customer::factory(200)->create();
        $this->call([
            // BusTypeSeeder::class,
            // LocationSeeder::class,
            // RolesAndPermissionsSeeder::class,
            // RouteSeeder::class,
            // RouteHourSeeder::class,
            // AgentSeeder::class,
            // BusDriverSeeder::class,
            // BusSeeder::class,
            BookingSeeder::class
        ]);

    }
}
