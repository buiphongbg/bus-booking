<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BusOrderDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'bus_order_id' => $this->faker->uuid(),
            'route_id' => $this->faker->numberBetween(1, 20),
            'start_location_id' => $this->faker->numberBetween(1, 20),
            'seat_id' => 'B' . $this->faker->numberBetween(1, 10),
            'time_to_start' => '22:00:00',
            'price' => 120000,
            'seat_status' => 'complete',
            'created_by' => 1
        ];
    }
}
