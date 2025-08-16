<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'image',
            'video',
            'document',
            'kbzpay',
            'wavepay',
            'bank',
            'cash',
            'personal_campaign',
            'charity_campaign',
            'home',
            'work',
            'current'
        ];
        foreach ($types as $type) {
            \App\Models\Type::create([
                'name' => $type
            ]);
        }
    }
}
