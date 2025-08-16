<?php

namespace Database\Seeders;

use App\Models\CommonTable;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CommonTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CommonTable::insert([
            [
                'type' => 'sort_option',
                'key' => 'newest',
                'value' => 'Newest',
                'label' => 'Newest',
                'description' => 'Sort campaigns by date',
                'sort_order' => 1,
            ],
            [
                'type' => 'sort_option',
                'key' => 'most_funded',
                'value' => 'Most Funded',
                'label' => 'Most Funded',
                'description' => 'Sort by current amount',
                'sort_order' => 2,
            ],
            [
                'type' => 'sort_option',
                'key' => 'ending_soon',
                'value' => 'Ending Soon',
                'label' => 'Ending Soon',
                'description' => 'Sort by end date',
                'sort_order' => 3,
            ],
            [
                'type' => 'error_message',
                'key' => 'invalid_code',
                'value' => 'The code is invalid',
                'label' => 'Invalid Code',
                'description' => 'Used when code is wrong',
                'sort_order' => null,
            ],
        ]);
    }
}
