<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use App\Services\campaign_update;

class CampaignUpdateController extends Controller
{
    protected $campaign_update;
    protected $relModels;
    protected $dropDownData;

    public function __construct(campaign_update $campaign_update)
    {
        // dd($campaign_update);
        // dd('CampaignUpdateController initialized');
        $this->campaign_update = $campaign_update;
        $this->relModels = ['campaigns', 'medias', 'type'];
        $this->dropDownData = [];

        parent::__construct(
            $this->campaign_update,
            false,
            $this->dropDownData,
            $this->relModels
        );
    }


    public function showByCampaign($campaignId)
    {
        // Eager load medias with their type
        $data = \App\Models\Campaign::with(['user', 'medias.type'])
            ->findOrFail($campaignId);
        // dd($data);

        $updatesCount = $this->campaign_update->getUpdatesByCampaignId($campaignId)->count();
        $donationsCount = Donation::where('campaign_id', $campaignId)->count();

        return view('campaign_update.show', [
            'data' => $data,
            'updates' => $this->campaign_update->getUpdatesByCampaignId($campaignId),
            'updatesCount' => $updatesCount,
            'donationsCount' => $donationsCount,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $data = $this->getValidatedData($request);
            if ($this->requestModel) {
                $data = $this->requestModel::create($data);
            }

            $resource = $this->createResource($data);

            if (!$resource) {
                abort(500, $this->customMessages->getMessage($this->customVariables->ACT_FAIL));
            }

            if ($this->shouldHandleConfigFile()) {
                $this->handleConfigFile($data);
            }

            if (method_exists($this, 'afterStore')) {
                $this->afterStore($resource);
            }

            $this->invalidateCache();

            return redirect()->route('personal_campaigns.show', $request->campaign_id);
        } catch (\Exception $e) {
            return response()->view('errors.500', [
                'message' => $this->customMessages->getMessage($this->customVariables->TRY_AGAIN)
            ], 500);
        }
    }
}
