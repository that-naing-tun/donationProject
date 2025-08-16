<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\City>
 */
class CityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected static $cachedStateIds;

    public function definition(): array
    {
        static::$cachedStateIds ??= \App\Models\State::pluck('id')->toArray();
        return [
            'state_id' => $this->faker->randomElement(static::$cachedStateIds),
            'name' => $this->faker->city(),
        ];
    }
}
