<?php

namespace App\Repositories;

use App\Models\Role;
use App\Contracts\roleInterface;
use Illuminate\Support\Collection;
use App\Contracts\charityInterface;


class charityRepository extends baseRepository implements charityInterface
{
    public function __construct()
    {
        parent::__construct(class_basename("Charity"));
    }
    public function getcharitybyId($charityId)
    {
        return $this->currentModel->find($charityId);
    }
}
