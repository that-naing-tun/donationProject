<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = ['pending', 'processing', 'approved', 'rejected', 'completed', 'failed', 'sunpended', 'active'];
        foreach ($statuses as $status) {
            Status::create([
                'name' => $status
            ]);
        }
    }
}
