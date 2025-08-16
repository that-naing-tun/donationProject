<?php

namespace App\Http\Controllers\Web\Admin;

use App\Services\types;
use App\Http\Controllers\Controller;

class TypeController extends Controller
{
    protected $typeService;
    public function __construct(types $typeService)
    {
        parent::__construct($typeService);
        $this->typeService = $typeService;
    }
}
