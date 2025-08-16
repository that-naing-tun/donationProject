<?php

namespace App\Contracts;

use App\Contracts\baseInterface;
use Illuminate\Support\Collection;

interface typeInterface extends baseInterface
{
    function gettypebyId($typeId);
}
