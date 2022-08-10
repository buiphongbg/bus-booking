<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for($i=1; $i <=100; $i++){
            Customer::create([
                'name'          => fake()->name(),
                'phone'         => faker()->numerify('##########'),
                'email'         => fake()->unique()->safeEmail(),
                'booked_count'  => rand(0,10),
                'dob'           => fake()->dateTimeBetween("1950-01-01", "2010-12-31")->format('d-m-Y'),
                'vip_number'    => faker()->numerify('##########')
            ]);
        }
    }
}
