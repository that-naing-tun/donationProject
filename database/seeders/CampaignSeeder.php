<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Charity;
use App\Models\Campaign;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    protected static array $cachedCharityIds;
    public function run(): void
    {
        static::$cachedCharityIds ??= Charity::query()
            ->pluck('id')->toArray();
        Campaign::factory(40)->create()->each(function ($campaign) {
            //creating data for media table
            $count = rand(1, 3);
            $campaign->medias()->createMany(
                Media::factory($count)->make()->toArray()
            );

            //creating data for campaign_charity table
            if ($campaign->type_id === 9) {
                $randomCharityIds = collect(static::$cachedCharityIds)->random(rand(1, 2))->all();
                $campaign->charities()->sync($randomCharityIds);
            }
        });
    }
}
