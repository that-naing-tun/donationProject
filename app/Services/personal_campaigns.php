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

class personal_campaigns extends common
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
    // In your service class (e.g. personal_campaigns service)
    public function findById($id, array $relations = [])
    {
        // Assuming $this->model is set to Campaign or relevant model
        return $this->campaignRepository->findById($id, $relations);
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
        $campaigns = collect($allDatas['personal_campaigns'] ?? []);
        // dd($campaigns);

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

    public function approveCampaign(Campaign $campaign,  $validatedData)
    {
        $statusData = Status::whereIn('name', ['approved', 'rejected', 'suspended'])->get();
        $statusName = match ($validatedData['action']) {
            'approve' => 'approved',
            'reject' => 'rejected',
            'suspend' => 'suspended',
        };
        $statusId = $statusData->firstWhere('name', $statusName)?->id;

        // Save changes to campaign
        $campaign->status_id  = $statusId;
        $campaign->remark = $validatedData['remark'];
        $campaign->approved_by =  Auth::user()->id;
        $campaign->save();
        // dd($campaign->user->email);
        Mail::to($campaign->user->email)->send(new CampaignStatusChanged($campaign));
        return $campaign;
    }


    public function getCommonTableData()
    {
        return CommonTable::where('type', 'sort_option')
            ->orderBy('sort_order')
            ->pluck('value', 'key');
    }
}
