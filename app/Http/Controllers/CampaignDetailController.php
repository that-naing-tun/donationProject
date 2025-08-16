<?php
namespace App\Http\Controllers;


use App\Services\campaigns;

class CampaignDetailController extends Controller
{
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;


    public function __construct(campaigns $campaigns)
    {
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user', 'approvedBy','donations','medias'];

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

        $sortOptions = $this->campaigns->getCommonTableData();

        // Pass filters to the service
        $filters = [
            'category' => request()->input('category'),
            'sort' => request()->input('sort'),
        ];

        $groupedCampaigns = $this->campaigns->getAllWithGroupedTypes($viewData, $filters);
        $viewData['allPersonalCampaigns'] = $groupedCampaigns['personal'];
        $viewData['allCharityCampaigns'] = $groupedCampaigns['charity'];
        $viewData['sortOptions'] = $sortOptions;
        // dd($viewData);

        return view($this->getBladePath(), $viewData);
    }

    public function campaignStory()
{
    // $campaign = $this->campaigns->findByIdWithRelations($id, $this->relModels);
    // dd($campaign);

    return view('campaignDetails.campaignUpdate');
    // return view('campaignDetails.campaignUpdate', compact('campaign'));
}





}
