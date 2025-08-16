<?php

namespace App\Services;


use App\Repositories\mediaRepository;
use App\Repositories\categoryRepository;

class medias extends common
{
    protected $mediaRepository;

    public function __construct(mediaRepository $mediaRepository)
    {
        parent::__construct($mediaRepository);
        $this->mediaRepository = $mediaRepository;
    }

    // Role-specific logic, not CRUD

}
