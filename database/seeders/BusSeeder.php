<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;
use \Carbon\Carbon;

class BusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Bus::insert([
            [
                'plate_number' => '51X2-1234',
                'registration' => '2021-09-23',
                'exp' => '2025-09-23',
                'last_location' => 1,
                'bus_type_id' => 1,
                'status' => 1,
                'created_by' => 1,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'plate_number' => '51X2-7634',
                'registration' => '2020-09-23',
                'exp' => '2024-09-23',
                'last_location' => 1,
                'bus_type_id' => 1,
                'status' => 1,
                'created_by' => 1,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'plate_number' => '51X2-5685',
                'registration' => '2021-09-23',
                'exp' => '2025-09-23',
                'last_location'=> 3,
                'bus_type_id' => 2,
                'status' => 1,
                'created_by' => 1,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'plate_number' => '51X2-2352',
                'registration' => '2020-09-23',
                'exp' => '2024-09-23',
                'last_location'=> 4,
                'bus_type_id' => 1,
                'status' => 1,
                'created_by' => 1,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'plate_number' => '51X2-4574',
                'registration' => '2021-09-23',
                'exp' => '2025-09-23',
                'last_location' => 1,
                'bus_type_id' => 1,
                'status' => 1,
                'created_by' => 1,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'plate_number' => '51X2-6743',
                'registration' => '2020-09-23',
                'exp' => '2024-09-23',
                'last_location' => 5,
                'bus_type_id' => 2,
                'status' => 1,
                'created_by' => 1,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ]
        ]);
    }
}
