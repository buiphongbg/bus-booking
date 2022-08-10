<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Customer;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name'          => $this->faker->name(),
            'phone'         => $this->faker->numerify('##########'),
            'personal_id'   => $this->faker->numerify('###-###-####'),
            'email'         => $this->faker->unique()->safeEmail(),
            'booked_count'  => rand(0,10),
            'dob'           => $this->faker->dateTimeBetween("1950-01-01", "2010-12-31")->format('Y-m-d'),
            'vip_number'    => $this->faker->numerify('##########')
        ];
    }
}
