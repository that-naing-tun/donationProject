<?php

namespace App\Repositories;

use App\Contracts\campaignUpdateInterface;


class campaignUpdateRepository extends baseRepository implements campaignUpdateInterface
{
    public function __construct()
    {
        parent::__construct(class_basename("CampaignUpdate"));
    }

    public function getUpdatesByCampaignId(int $campaignId)
    {
        return $this->currentModel->where('campaign_id', $campaignId)->get();
    }
    public function findByIdWithRelations(int $id, array $relations = [])
    {
        return $this->currentModel->with($relations)->findOrFail($id);
    }
}
