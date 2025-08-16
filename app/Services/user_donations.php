<?php

namespace App\Services;

use App\Models\Donation;
use App\Repositories\donationRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class user_donations extends common
{
    protected $donationRepository;

    public function __construct(donationRepository $donationRepository)
    {
        parent::__construct($donationRepository);
        $this->donationRepository = $donationRepository;
    }
}
