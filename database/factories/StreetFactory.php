<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Street>
 */
class StreetFactory extends Factory
{
    /**
     * Cached ward IDs to avoid repeated DB queries.
     *
     * @var array|null
     */
    protected static $cachedWardIds;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static::$cachedWardIds ??= \App\Models\Ward::pluck('id')->toArray();
        return [
            'ward_id' => $this->faker->randomElement(static::$cachedWardIds),
            'name' => $this->faker->streetName(),
        ];
    }
}
