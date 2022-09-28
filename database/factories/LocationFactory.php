<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'code' => $this->faker->countryCode,
            'loc_id' => $this->faker->unique()->randomDigitNot(0),
            'main' => 1
        ];
    }

    public function subLocation(int $locId): LocationFactory
    {
        return $this->state(function (array $attributes) use ($locId) {
            return [
                'loc_id' => $locId
            ];
        });
    }
}
