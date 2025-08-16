<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Township>
 */
class TownshipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected static $cachedCityIds;
    public function definition(): array
    {
        static::$cachedCityIds ??= \App\Models\City::pluck('id')->toArray();
        return [
            'city_id' => $this->faker->randomElement(static::$cachedCityIds),
            'name' => $this->faker->word,
        ];
    }
}
