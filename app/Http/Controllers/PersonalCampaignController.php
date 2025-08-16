<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCampaignRequest;
use App\Models\User;
use App\Services\users;
use App\Models\Campaign;
use App\Models\CampaignUpdate;
use App\Traits\HasMessage;
use App\Models\CommonTable;
use App\Models\Donation;
use App\Services\categories;
use Illuminate\Http\Request;

use App\Services\personal_campaigns;
use App\Notifications\CampaignCreatedNotification;

class PersonalCampaignController extends Controller
{
    protected ?string $notificationClass = CampaignCreatedNotification::class;
    // protected string $MSG_SERVICE = 'Campaigns';
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;


    public function __construct(personal_campaigns $campaigns)
    {
        // $campaign = Campaign::with('medias')->find(35);
        // dd($campaign->medias);

        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user', 'approvedBy', 'medias', 'donations'];

        $this->dropDownData = ['category'];
        parent::__construct($this->campaigns, false, $this->dropDownData, $this->relModels);


        parent::__construct(
            $this->campaigns,
            false,
            $this->dropDownData,
            $this->relModels,
        );
    }

    public function index()
    {
        $viewData = parent::index()->getData();
        // dd($viewData);

        $sortOptions = $this->campaigns->getCommonTableData();

        // Pass filters to the service
        $filters = [
            'category' => request()->input('category'),
            'sort' => request()->input('sort'),
        ];
        // dd($filters);

        $groupedCampaigns = $this->campaigns->getAllWithGroupedTypes($viewData, $filters);
        $viewData['allPersonalCampaigns'] = $groupedCampaigns['personal'];
        // dd($viewData['allPersonalCampaigns']);
        $viewData['allCharityCampaigns'] = $groupedCampaigns['charity'];
        $viewData['sortOptions'] = $sortOptions;
        // dd($viewData);

        return view($this->getBladePath(), $viewData);
    }

    public function show($id)
    {
        $data = $this->service->findById($id, $this->relModels);
        $updatesCount = CampaignUpdate::where('campaign_id', $id)->count();
        $donationsCount = Donation::where('campaign_id', $id)->count();
        // dd($donationsCount);
        return view("personal_campaigns.show", compact('data', 'updatesCount', 'donationsCount'));
    }
}
