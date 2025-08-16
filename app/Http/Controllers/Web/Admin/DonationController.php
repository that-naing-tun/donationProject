<?php

namespace App\Http\Controllers\Web\Admin;
use App\Http\Controllers\Controller;
use App\Services\donations;

class DonationController extends Controller
{
    protected $donationService;
    protected $requestType;
    protected array $searchFields = ['type','campaign','user'];
    public function __construct(donations $donationService)
    {
        parent::__construct($donationService,false,[],[],$this->searchFields);
        $this->donationService = $donationService;
    }
}
