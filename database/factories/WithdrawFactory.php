<?php

namespace Database\Factories;

use App\Models\Type;
use App\Models\User;
use App\Models\Status;
use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Withdraw>
 */
class WithdrawFactory extends Factory
{
    protected static $cachedCampaignIds;
    protected static $cachedUserIds;
    protected static $cachedAdminId;
    protected static $cachedTypeIds;
    protected static $cachedStatusIds;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static::$cachedCampaignIds ??= Campaign::pluck('id')->toArray();
        static::$cachedUserIds ??= User::pluck('id')->toArray();
        static::$cachedTypeIds ??= Type::whereIn('name', ['kbzpay', 'wavepay', 'bank', 'cash'])->pluck('id')->toArray();
        static::$cachedStatusIds ??= Status::pluck('id')->toArray();
        static::$cachedAdminId ??= User::whereHas('roles', function ($q) {
            $q->where('name', 'Admin');
        })->value('id');
        return [
            'campaign_id' => $this->faker->randomElement(static::$cachedCampaignIds),
            'user_id' => $this->faker->randomElement(static::$cachedUserIds),
            'type_id' => $this->faker->randomElement(static::$cachedTypeIds),
            'status_id' => $this->faker->randomElement(static::$cachedStatusIds),
            'amount' => $this->faker->randomFloat(2, 100, 10000),
            'issued_by' => static::$cachedAdminId,
        ];
    }
}
