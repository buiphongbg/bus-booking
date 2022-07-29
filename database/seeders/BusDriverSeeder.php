<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\BusDriver;

class BusDriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BusDriver::create([
            'name'          => Str::random(10). ' '. Str::random(20),
            'dob'           => '1982-08-03', 
            'personal_id'   => '1234214235423',
            'work_status'   => 'free', 
            'last_location' => 1,
            'status'        => true,
            'start_date'    => now()
        ]);

        BusDriver::create([
            'name'          => Str::random(10). ' '. Str::random(20),
            'dob'           => '1972-07-03', 
            'personal_id'   => '1234214235423',
            'work_status'   => 'stand_by', 
            'address'       => '123 Hai Ba Trung Quan 3, HCM',
            'last_location' => 2,
            'status'        => true,
            'start_date'    => now()
        ]);

        BusDriver::create([
            'name'          => Str::random(10). ' '. Str::random(20),
            'dob'           => '1992-09-20', 
            'personal_id'   => '1234214235423',
            'work_status'   => 'busy', 
            'last_location' => 4,
            'status'        => true,
            'start_date'    => now()
        ]);

        BusDriver::create([
            'name'          => Str::random(10). ' '. Str::random(20),
            'dob'           => '1992-09-20', 
            'personal_id'   => '1234214235423',
            'last_location' => 5,
            'status'        => false,
            'start_date'    => now()
        ]);
    }
}
