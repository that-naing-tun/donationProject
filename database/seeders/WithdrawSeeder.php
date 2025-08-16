<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WithdrawSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Withdraw::factory(10)->create()->each(function ($withdraw) {
            $withdraw->transitions()->create([
                'status_id' => $withdraw->status_id,
                'amount' => $withdraw->amount
            ]);
        });
    }
}
