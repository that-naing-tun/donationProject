<?php

namespace App\Http\Controllers\Web\Admin;
use App\Traits\HasCustomVariables;
use App\Traits\HasMessage;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\users;
use App\Http\Requests\usersRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // use HasCustomVariables;
    // use HasMessage;
    protected $userService;
    protected $requestType;
    protected $dropdownData;
    protected array $searchFields;
    public function __construct(users $userService)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        $this->relModels = ['roles', 'permissions'];
        $this->dropdownData = ['role'];
        $this->searchFields = ['name', 'email'];
        parent::__construct($userService,false,$this->dropdownData, $this->relModels, $this->searchFields);
        $this->userService = $userService;
    }

    public function assignRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|exists:roles,id',
        ]);

        $userId = $request->input('user_id');
        $roleId = $request->input('role');

        $user = $this->userService->findById($userId);
        $this->userService->syncOrDetachRelationship($user, 'roles', [$roleId], true);


        $this->invalidateCache();

        return redirect()->route('users.index');
    }
}
