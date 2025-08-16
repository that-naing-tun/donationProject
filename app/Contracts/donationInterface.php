<?php

namespace App\Contracts;

use App\Contracts\baseInterface;

interface donationInterface extends baseInterface
{
    public function getDonationsByCampaignId($campaignId);
}
