<?php

namespace App\Services;

use App\Models\Donation;
use App\Repositories\donationRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class donations extends common
{
    protected $donationRepository;

    public function __construct(donationRepository $donationRepository)
    {
        parent::__construct($donationRepository);
        $this->donationRepository = $donationRepository;
    }

    public function getDonationsByCampaignId($campaignId)
    {
        return $this->donationRepository->getDonationsByCampaignId($campaignId);
    }


    public function getMonthlyDonationAmounts(int $months = 12, int $startYear = null, int $startMonth = 1): array
{
    $startYear = $startYear ?? now()->year;
    $startMonth = $startMonth ?? now()->month;

    $startDate = Carbon::create($startYear, $startMonth, 1)->startOfMonth();

    $donations = Donation::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as `year_month`, SUM(fundraise_amount) as total_amount')
        ->where('created_at', '>=', $startDate)
        ->groupBy('year_month')
        ->orderBy('year_month')
        ->get()
        ->keyBy('year_month');

    $labels = [];
    $data = [];

    for ($i = 0; $i < $months; $i++) {
        $date = $startDate->copy()->addMonths($i);
        $key = $date->format('Y-m');
        $labels[] = $date->format('M');
        $data[] = round($donations[$key]->total_amount ?? 0, 2);
    }

    return [
        'labels' => $labels,
        'data' => $data
    ];
}


    public function getRecentDonations($limit = 5)
        {
            return Donation::with(['user', 'campaign'])->latest()->take($limit)->get();
        }


}
