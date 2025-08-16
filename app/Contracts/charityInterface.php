<?php

namespace App\Contracts;

use App\Contracts\baseInterface;
use Illuminate\Support\Collection;

interface charityInterface extends baseInterface
{
    function getcharitybyId($charityId);
}
