<?php

namespace App\Repositories;

use App\Models\Donation;
use App\Contracts\donationInterface;


class donationRepository extends baseRepository implements donationInterface
{
    public function __construct()
    {
        parent::__construct(class_basename("Donation"));
    }

    public function getDonationsByCampaignId($campaignId)
    {
        return \App\Models\Donation::where('campaign_id', $campaignId)
            ->with('user.medias.type')
            ->latest()
            ->get();
    }

}
