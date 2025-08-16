<?php

namespace App\Contracts;

use App\Contracts\baseInterface;
use Illuminate\Support\Collection;

interface campaignInterface extends baseInterface
{
    function getcampaignbyId($campignId);
    public function filter(array $filters);
    public function getFeaturedCampaignsByType(string $type, int $limit): Collection;
    public function getAlphabeticalCampaignsByType(string $type, int $limit, array $excludeIds = []): Collection;
}
