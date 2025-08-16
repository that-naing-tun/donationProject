<?php

namespace App\Repositories;

use App\Contracts\userInterface;
use Illuminate\Database\Eloquent\Collection;

class userRepository extends baseRepository implements userInterface
{
    public function __construct()
    {
        parent::__construct(class_basename("User"));
    }
    public function getByEmail($email)
    {
        return [];
    }
}
