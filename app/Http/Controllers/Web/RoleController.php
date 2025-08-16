<?php

namespace App\Http\Controllers\Web;

use App\Models\Role;
use App\Services\roles;
use Illuminate\Http\Request;
use App\Http\Requests\roleRequest;
use App\Http\Controllers\Controller;

class RoleController extends Controller
{
    protected $roleService;
    protected $requestType;
    public function __construct(roles $roleService)
    {
        parent::__construct($roleService, model: Role::class);
        $this->roleService = $roleService;
    }
}
