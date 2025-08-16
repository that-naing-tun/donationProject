<?php

namespace App\Http\Controllers;

use App\Services\profiles;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    protected $user;
    protected $relModels;
    protected $dropDownData;


    public function __construct(profiles $user)
    {
        // dd("ok");
        $this->user = $user;
        $this->relModels = ['campaigns','donations'];

        $this->dropDownData = [];
        parent::__construct($this->user, false, $this->dropDownData, $this->relModels);

    }
}
