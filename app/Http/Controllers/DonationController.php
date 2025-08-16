<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use App\Models\CampaignUpdate;
use App\Services\user_donations;

class DonationController extends Controller
{
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $donations;

    public function __construct(user_donations $donations)
    {
        $this->donations = $donations;
        $this->relModels = ['campaign', 'user', 'type', 'medias'];

        $this->dropDownData = ['category'];
        parent::__construct($this->donations, false, $this->dropDownData, $this->relModels);

        parent::__construct(
            $this->donations,
            false,
            $this->dropDownData,
            $this->relModels,
        );
    }

    public function store(Request $request)
    {
        // Call the parent store method to store the donation
        $response = parent::store($request); // This stores the donation

        // Get the campaign using campaign_id from request
        $campaign = \App\Models\Campaign::findOrFail($request->campaign_id);

        // Add fundraise_amount to current_amount
        $fundAmount = floatval($request->fundraise_amount);
        $currentAmount = floatval($campaign->current_amount);

        $campaign->current_amount = $currentAmount + $fundAmount;

        // Save the updated campaign
        $campaign->save();

        return $response;
    }


    public function donationsByCampaign($campaignId)
    {
        $data = app(\App\Services\campaigns::class)->findById($campaignId, ['user']);
        // dd($data);
        // Get all donations for this campaign, with donor info
        $donations = $this->service->getDonationsByCampaignId($campaignId);
        // dd($donations);

        // Count donations for tab badge (optional)
        $donationsCount = $donations->count();
        $updatesCount = CampaignUpdate::where('campaign_id', $campaignId)->count();
        // dd($donationsCount);

        return view('campaignDetails.campaignDonation', compact('data', 'donations', 'donationsCount', 'updatesCount'));
    }
}
