<?php

namespace Database\Factories;

use App\Models\Type;
use App\Models\User;
use App\Models\Status;
use App\Models\Campaign;
use App\Models\RoleUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Donation>
 */
class DonationFactory extends Factory
{
    protected static $cachedUserIds;
    protected static $cachedCampaignIds;
    protected static $cachedTypeIds;
    protected static $cachedStatusIds;
    protected static $cachedAdminId;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static::$cachedUserIds ??= User::pluck('id')->toArray();
        static::$cachedCampaignIds ??= Campaign::pluck('id')->toArray();
        static::$cachedTypeIds ??= Type::whereIn('name', ['kbzpay', 'wavepay', 'bank', 'cash'])->pluck('id')->toArray();
        static::$cachedStatusIds ??= Status::pluck('id')->toArray();
        static::$cachedAdminId ??= RoleUser::whereHas('role', function ($query) {
            $query->where('name', 'Admin');
        })->value('user_id');

        return [
            'user_id' => $this->faker->randomElement(static::$cachedUserIds),
            'campaign_id' => $this->faker->randomElement(static::$cachedCampaignIds),
            'type_id' => $this->faker->randomElement(static::$cachedTypeIds),
            'status_id' => $this->faker->randomElement(static::$cachedStatusIds),
            'fundraise_amount' => $this->faker->randomFloat(2, 1000, 100000),
            'operation_amount' => $this->faker->optional()->randomFloat(2, 100, 10000),
            'checked_by' => static::$cachedAdminId,
        ];
    }
}
