<?php

namespace App\Services;

use App\Mail\CharityStatusChanged;
use App\Models\Charity;
use App\Models\Role;
use App\Models\User;
use App\Contracts\roleInterface;
use Illuminate\Support\Collection;
use App\Repositories\roleRepository;
use Illuminate\Support\Facades\Mail;

use App\Repositories\charityRepository;
use Illuminate\Support\Facades\Auth;

class charities extends common
{
    protected $charityRepository;

    public function __construct(charityRepository $charityRepository)
    {
        parent::__construct($charityRepository);
        $this->charityRepository = $charityRepository;
    }

    public function approveCharity(Charity $charity, $validatedData)
    {
        $charity->status_id  = $validatedData['status_id'];
        $charity->remark = $validatedData['remark'];
        $charity->approved_by  = Auth::id();
        $charity->save();

        Mail::to($charity->company_email)->send(new CharityStatusChanged($charity));

        return $charity;
    }


}
