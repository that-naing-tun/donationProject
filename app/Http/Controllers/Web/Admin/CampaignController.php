<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Campaign;
use App\Services\campaigns;
use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Support\Facades\Request;
use App\Mail\CampaignStatusChanged;
use Illuminate\Support\Facades\Mail;

class CampaignController extends Controller
{

    protected $campaignService;
    protected $relModels;
    protected $requestType;
    protected $dropdownData;
    protected  array $searchFields;

    public function __construct(campaigns $campaignService)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();

        $this->relModels = ['user', 'category', 'approvedBy','type','status'];
        $this->dropdownData = ['category','type'];
        $this->searchFields = ['title', 'description'];
        parent::__construct($campaignService, false, $this->dropdownData ,$this->relModels, $this->searchFields);

        $this->campaignService = $campaignService;

    }
    public function filter(Request $request)
    {
        $filters = $request->only(['type_id', 'category_id', 'start_date', 'end_date']);
        $campaigns = $this->campaignService->filterCampaigns($filters);

        return view('campaigns.index', [
            'campaigns' => $campaigns
        ]);
    }


    // public function handleApproval( Campaign $campaign)
    // {
    //     $validatedData = request()->validate([
    //         'action' => 'required|in:approve,reject,suspend',
    //         'remark' => 'required|string|max:1000',
    //     ]);
    //     $this->campaignService->approveCampaign($campaign, $validatedData);


    //     return redirect()->route('campaigns.index');
    // }

    public function handleApproval(Campaign $campaign)
{
    $validatedData = request()->validate([
        'status_id' => 'required|exists:statuses,id',
        'remark' => 'required|string|max:1000',
    ]);

    $this->campaignService->approveCampaign($campaign, $validatedData);

    return redirect()->route('campaigns.index');
}


}
