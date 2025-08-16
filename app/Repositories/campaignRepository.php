<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use App\Contracts\campaignInterface;


class campaignRepository extends baseRepository implements campaignInterface
{
    public function __construct()
    {
        parent::__construct(class_basename("Campaign"));
    }
    public function getcampaignbyId($campaignId)
    {
        return $this->currentModel->find($campaignId);
    }

    public function findByIdWithRelations(int $id, array $relations = [])
    {
        return $this->currentModel->with($relations)->findOrFail($id);
    }


    public function filter(array $filters)
    {
        return $this->currentModel->where('status', 'active')->get();

        if (!empty($filters['type_id'])) {
            $query->where('type_id', $filters['type_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('created_at', [$filters['start_date'], $filters['end_date']]);
        }

        return $query->get();
    }

    protected function baseCampaignQuery(string $type, array $excludeIds = []): \Illuminate\Database\Eloquent\Builder
    {
        return $this->currentModel->newQuery()
            ->ofType($type)
            ->validStatus()
            ->when(!empty($excludeIds), fn($query) => $query->whereNotIn('id', $excludeIds));
    }

    public function getFeaturedCampaignsByType(string $type, int $limit): Collection
    {
        return $this->baseCampaignQuery($type)
            ->featured()
            ->limit($limit)
            ->get();
    }

    public function getAlphabeticalCampaignsByType(string $type, int $limit, array $excludeIds = []): Collection
    {
        return $this->baseCampaignQuery($type, $excludeIds)
            ->alphabetical()
            ->limit($limit)
            ->get();
    }
}
