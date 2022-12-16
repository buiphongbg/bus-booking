<?php

namespace Database\Factories;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListBusOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'code' => $this->faker->uuid(),
            'route_id' => $this->faker->numberBetween(1, 20),
            'route_hour_id' => $this->faker->numberBetween(1, 20),
            'bus_type_id' => $this->faker->numberBetween(1, 2),
            'date_to_start' => Carbon::now()->toDateString(),
            'status' => 'pending'
        ];
    }
}
