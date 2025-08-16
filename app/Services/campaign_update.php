<?php

namespace App\Services;

use App\Repositories\campaignUpdateRepository;

class campaign_update extends common
{
    protected $repository;

    public function __construct(campaignUpdateRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getUpdatesByCampaignId($campaignId, $perPage = 10)
    {
        return $this->repository->getUpdatesByCampaignId($campaignId);
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }
}
