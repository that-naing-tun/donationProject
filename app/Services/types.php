<?php

namespace App\Services;


use App\Repositories\typeRepository;
use App\Repositories\categoryRepository;

class types extends common
{
    protected $typeRepository;

    public function __construct(typeRepository $typeRepository)
    {
        parent::__construct($typeRepository);
        $this->typeRepository = $typeRepository;
    }

    // Role-specific logic, not CRUD

}
