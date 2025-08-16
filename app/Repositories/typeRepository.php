<?php

namespace App\Repositories;

use App\Contracts\typeInterface;
use Illuminate\Support\Collection;
use App\Contracts\categoryInterface;

class typeRepository extends baseRepository implements typeInterface
{
    public function __construct()
    {

        parent::__construct(class_basename("Type"));


    }
    public function gettypebyId($typeId)
    {
        return $this->currentModel->find($typeId);
    }
}
