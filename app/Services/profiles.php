<?php

namespace App\Services;

use App\Models\Role;
use App\Contracts\roleInterface;
use App\Models\User;
use App\Repositories\userRepository;

use Illuminate\Support\Collection;

class profiles extends common
{
    protected $userRepository;

    public function __construct(userRepository $userRepository)
    {
        parent::__construct($userRepository);
        $this->userRepository = $userRepository;
    }


    public function getByEmail($email)
    {
        return $this->userRepository->getByEmail($email);
    }

    public function query()
    {
        return \App\Models\User::query();
    }
}
