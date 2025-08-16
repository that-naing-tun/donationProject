<?php

namespace App\Http\Controllers;

use App\Services\users;
use App\Models\Campaign;
use App\Traits\HasMessage;
use App\Services\campaigns;
use App\Services\categories;
use Illuminate\Http\Request;

use App\Traits\HasCustomVariables;
use Illuminate\Support\Collection;


class HomeController extends Controller
{
    // use HasCustomVariables;
    // use HasMessage;
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $campaigns;
    public function __construct(campaigns $campaigns)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->campaigns = $campaigns;
        $this->relModels = ['category', 'user', 'approvedBy'];
        $this->dropDownData = ['category'];
        parent::__construct($this->campaigns, false, $this->dropDownData, $this->relModels);
    }

    public function index()
    {
        $viewData = parent::index()->getData();

        $campaigns = $viewData['campaigns'];

        $searchTerm = request('search');

        if ($searchTerm) {
            $filteredCampaigns = Campaign::where(function ($query) use ($searchTerm) {
                $query->where('title', 'LIKE', "%$searchTerm%")
                    ->orWhere('description', 'LIKE', "%$searchTerm%")
                    ->orWhereHas('category', function ($q) use ($searchTerm) {
                        $q->where('name', 'LIKE', "%$searchTerm%");
                    });
            })
                ->whereIn('status_id', [3, 8])
                ->get();
            // $filteredCampaigns = $campaigns->filter(function ($campaign) use ($searchTerm) {
            //     $matchesSearch = str_contains(strtolower($campaign->title), strtolower($searchTerm)) ||
            //         str_contains(strtolower($campaign->description), strtolower($searchTerm));
            //     $validStatus = in_array($campaign->status_id, [3, 8]);

            //     return $matchesSearch && $validStatus;
            // });

            $viewData['searchResults'] = $filteredCampaigns;
            $viewData['showSearchResults'] = true;
        } else {
            $limit = 10;

            $filteredByStatus = $campaigns->filter(function ($campaign) {
                return in_array($campaign->status_id, [3, 8]);
            });

            $viewData['featuredPersonalCampaigns'] = $this->filterCampaignsByTypeWithFallback($filteredByStatus, 8, $limit);
            $viewData['featuredCharityCampaigns'] = $this->filterCampaignsByTypeWithFallback($filteredByStatus, 9, $limit);
            $viewData['showSearchResults'] = false;
        }

        return view('welcome', $viewData);
    }



    protected function filterCampaignsByTypeWithFallback(Collection $campaigns, int $typeId, int $limit): Collection
    {
        $filtered = $campaigns->filter(function ($c) use ($typeId) {
            return $c->type_id == $typeId && in_array($c->status_id, [3, 8]);
        });

        $featured = $filtered
            ->filter(function ($c) {
                return $c->goal_amount > 0 && ($c->current_amount >= ($c->goal_amount * 0.5));
            })
            ->sortByDesc(function ($c) {
                return $c->current_amount / max($c->goal_amount, 1);
            })
            ->take($limit);

        $count = $featured->count();

        if ($count < $limit) {
            $excludeIds = $featured->pluck('id')->toArray();

            $additional = $filtered
                ->reject(function ($c) use ($excludeIds) {
                    return in_array($c->id, $excludeIds);
                })
                ->sortBy(function ($c) {
                    return strtolower($c->title);
                })
                ->take($limit - $count);

            return $featured->concat($additional)->values();
        }

        return $featured->values();
    }
    public function about()
    {
        return view('about');
    }
    public function contact()
    {
        return view('contact');
    }
}
