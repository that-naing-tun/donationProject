<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ward>
 */
class WardFactory extends Factory
{
    /**
     * Cached township IDs to avoid repeated DB queries.
     *
     * @var array|null
     */
    protected static $cachedTownshipIds;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static::$cachedTownshipIds ??= \App\Models\Township::pluck('id')->toArray();
        return [
            'township_id' => $this->faker->randomElement(static::$cachedTownshipIds),
            'name' => $this->faker->word(),
        ];
    }
}
