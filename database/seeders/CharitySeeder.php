<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Charity;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CharitySeeder extends Seeder
{
    protected static array $cachedUserIds;
    public function run(): void
    {
        static::$cachedUserIds ??= User::pluck('id')->toArray();
        Charity::factory(10)->create()->each(function ($charity) {
            $randomUserIds = collect(static::$cachedUserIds)->random(rand(1, 3))->all();
            $charity->users()->sync($randomUserIds);
        });

    }
}
