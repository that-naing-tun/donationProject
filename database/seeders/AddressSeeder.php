<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Address::factory(10)->create()->each(function ($address) {
            $userIds = User::pluck('id')->random(rand(1, 3))->toArray();
            $address->users()->sync($userIds);
        });
    }
}
