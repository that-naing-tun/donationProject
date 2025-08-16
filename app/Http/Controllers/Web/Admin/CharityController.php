<?php

namespace App\Http\Controllers\Web\Admin;


use App\Models\Charity;
use App\Services\charities;
use App\Http\Controllers\Controller;

class CharityController extends Controller
{
    protected $campaignService;
    protected $relModels;
    protected $charityService;
    protected $requestType;
    protected $dropdownData;
    protected array $searchFields;
    public function __construct(charities $charityService)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->relModels = ['users', 'campaigns', 'approvedBy','status'];
        $this->dropdownData = ['status'];
        $this->searchFields = ['name', 'description'];
        parent::__construct($charityService, false, $this->dropdownData,$this->relModels, $this->searchFields);
        $this->charityService = $charityService;
    }

    public function handleApproval(Charity $charity)
    {
        $validatedData = request()->validate([
            'status_id' => 'required|exists:statuses,id',
            'remark' => 'required|string|max:1000',
        ]);

        $this->charityService->approveCharity($charity, $validatedData);

        return redirect()->route('charities.index');
    }

}

