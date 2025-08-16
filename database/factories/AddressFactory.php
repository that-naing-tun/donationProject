<?php

namespace Database\Factories;

use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected static $cachedStreetIds;
    protected static $cachedTypeIds;

    public function definition(): array
    {
        static::$cachedStreetIds ??= \App\Models\Street::pluck('id')->toArray();
        static::$cachedTypeIds ??= Type::whereIn('name', ['home', 'work','current'])->pluck('id')->toArray();
        
        return [
            'street_id' => $this->faker->randomElement(static::$cachedStreetIds),
            'type_id'=> $this->faker->randomElement(static::$cachedTypeIds),
            'block' => $this->faker->word(),
            'unit' => $this->faker->word(),
        ];
    }
}
