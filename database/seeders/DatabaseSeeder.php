<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Charity;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        //User::factory(10)->create();

        User::factory()->create([   
            'name' => 'Admin',
            'email' => 'yanaung85@gmail.com',
            'password' => 'Super@LVLadmin'
        ]);
        User::factory()->create([
            'name' => 'yelinnoo',
            'email' => 'ylo@gmail.com',
            'password' => Hash::make('password')
        ]);


        $this->call([
            TypeSeeder::class,
            StatusSeeder::class,
            RoleSeeder::class,
            PermissionSeeder::class,
            RoleUserSeeder::class,
            PermissionRole::class,
            MessageSeeder::class,
            CategorySeeder::class,
            CharitySeeder::class,
            CampaignSeeder::class,
            DonationSeeder::class,
            WithdrawSeeder::class,
            StateSeeder::class,
            CitySeeder::class,
            TownshipSeeder::class,
            WardSeeder::class,
            StreetSeeder::class,
            AddressSeeder::class,
            CommonTableSeeder::class
        ]);
    }
}
