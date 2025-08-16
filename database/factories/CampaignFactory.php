<?php

namespace Database\Factories;

use App\Models\Type;
use App\Models\User;
use App\Models\Status;
use App\Models\Category;
use App\Models\RoleUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Campaign>
 */
class CampaignFactory extends Factory
{
    protected static $cachedUserIds;
    protected static $cachedCategoryIds;
    protected static $cachedTypeIds;
    protected static $cachedAdminId;
    // protected static $cachedStatusId;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static::$cachedUserIds ??= User::pluck('id')->toArray();
        static::$cachedCategoryIds ??= Category::pluck('id')->toArray();
        static::$cachedTypeIds ??= Type::whereIn('name', ['personal_campaign', 'charity_campaign'])->pluck('id')->toArray();
        // static::$cachedStatusId ??= Status::pluck('id')->toArray();
        static::$cachedAdminId ??= RoleUser::whereHas('role', function ($query) {
            $query->where('name', 'Admin');
        })->value('user_id');


        return [
            'category_id' => $this->faker->randomElement(static::$cachedCategoryIds),
            'user_id' => $this->faker->randomElement(static::$cachedUserIds),
            'approved_by' => static::$cachedAdminId,
            'type_id' => $this->faker->randomElement(static::$cachedTypeIds),
            // 'status_id' => $this->faker->randomElement(static::$cachedStatusId),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(5),
            'goal_amount' => $this->faker->randomFloat(2, 1000, 100000),
            // 'current_amount' => $this->faker->randomFloat(2, 0, 100000),
            'start_date' => $this->faker->dateTimeBetween('-1 year', '+1 year'),
            'end_date' => $this->faker->dateTimeBetween('+1 year', '+2 years'),
            'remark' => $this->faker->text(100),
        ];
    }
}
