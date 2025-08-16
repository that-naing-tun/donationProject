<?php

namespace App\Services;

use App\Models\CommonTable;
use Illuminate\Support\Collection;
use App\Repositories\campaignRepository;
use App\Models\Campaign;
use App\Models\Status;
use Illuminate\Support\Facades\Mail;
use App\Mail\CampaignStatusChanged;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class campaigns extends common
{
    protected $campaignRepository;

    public function __construct(campaignRepository $campaignRepository)
    {
        parent::__construct($campaignRepository);
        $this->campaignRepository = $campaignRepository;
    }

    public function filterCampaigns(array $filters)
    {
        return $this->campaignRepository->filter($filters);
    }

    public function findByIdWithRelations(int $id, array $relations = [])
    {
        // Assuming your repository has a method to get a query builder or model
        // You can add this method in your repository if it doesn't exist yet

        return $this->campaignRepository->findByIdWithRelations($id, $relations);
    }




    public function getFeaturedCampaignsByType(string $type, int $limit = 10): Collection
    {
        $featured = $this->campaignRepository->getFeaturedCampaignsByType($type, $limit);
        $count = $featured->count();

        if ($count < $limit) {
            $needed = $limit - $count;
            $excludeIds = $featured->pluck('id')->toArray();

            $additional = $this->campaignRepository->getAlphabeticalCampaignsByType($type, $needed, $excludeIds);

            return $featured->concat($additional);
        }

        return $featured;
    }

    public function getAllWithGroupedTypes($allDatas = null, $filters = [])
    {
        $campaigns = collect($allDatas['campaigns'] ?? []);

        // ✅ Apply category filter (collection filter)
        if (!empty($filters['category'])) {
            $campaigns = $campaigns->filter(function ($campaign) use ($filters) {
                return $campaign->category->name === $filters['category'];
            });
        }


        // ✅ Apply sorting
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'Most Funded':
                    $campaigns = $campaigns->sortByDesc('current_amount');
                    break;
                case 'Ending Soon':
                    $campaigns = $campaigns->sortBy('end_date');
                    break;
                default: // Newest
                    $campaigns = $campaigns->sortByDesc('created_at');
            }
        } else {
            $campaigns = $campaigns->sortByDesc('created_at'); // default
        }

        // ✅ Group after filtering
        $grouped = $campaigns->whereIn('type_id', [8, 9])->groupBy('type_id');

        return [
            'personal' => $grouped[8] ?? collect(),
            'charity' => $grouped[9] ?? collect(),
        ];
    }

    public function approveCampaign(Campaign $campaign, $validatedData)
    {
        $campaign->status_id = $validatedData['status_id'];
        $campaign->remark = $validatedData['remark'];
        $campaign->approved_by = Auth::user()->id;
        $campaign->save();

        Mail::to($campaign->user->email)->send(new CampaignStatusChanged($campaign));

        return $campaign;
    }

    public function getCommonTableData()
    {
        return CommonTable::where('type', 'sort_option')
            ->orderBy('sort_order')
            ->pluck('value', 'key');
    }


    public function getMonthlyCampaignCounts(int $months = 12, int $startYear = null, int $startMonth = 1): array
    {
        $startYear = $startYear ?? now()->year;
        $startMonth = $startMonth ?? now()->month;

        $startDate = Carbon::create($startYear, $startMonth, 1)->startOfMonth();

        // Get all campaigns from start date
        $campaigns = Campaign::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as `year_month`'),
            DB::raw('COUNT(*) as count')
        )
            ->where('created_at', '>=', $startDate)
            ->groupBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
            ->orderBy(DB::raw('DATE_FORMAT(created_at, "%Y-%m")'))
            ->get()
            ->keyBy('year_month');

        $labels = [];
        $data = [];

        // Build 12 months from the start date
        for ($i = 0; $i < $months; $i++) {
            $date = $startDate->copy()->addMonths($i);
            $key = $date->format('Y-m');
            $monthName = $date->format('M'); // "Jan", "Feb", etc.

            $labels[] = $monthName;
            $data[] = $campaigns[$key]->count ?? 0;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}
