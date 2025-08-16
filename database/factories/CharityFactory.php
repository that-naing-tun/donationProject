<?php

namespace Database\Factories;

use App\Models\Status;
use App\Models\RoleUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Charity>
 */
class CharityFactory extends Factory
{
    protected static int $cachedAdminId;
    protected static array $cachedStatusIds;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static::$cachedStatusIds ??= Status::pluck('id')->toArray();
        static::$cachedAdminId ??= RoleUser::whereHas('role', function ($query) {
            $query->where('name', 'Admin');
        })->value('user_id');
        return [
            'approved_by' => static::$cachedAdminId,
            'status_id' => $this->faker->randomElement(static::$cachedStatusIds),
            'name' => $this->faker->company,
            'purpose' => $this->faker->text(200),
            'board_member' => $this->faker->numberBetween(1, 10),
            'established_date' => $this->faker->date(),
            'website_link' => $this->faker->url,
            'company_email' => $this->faker->unique()->safeEmail,
            'company_phone' => $this->faker->phoneNumber,
            'company_address' => $this->faker->address,
            'remark' => $this->faker->text(100),
        ];
    }
}
