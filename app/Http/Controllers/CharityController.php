<?php

namespace App\Http\Controllers;
use App\Models\User;

use App\Services\charity;
use App\Events\CharityCreated;
use Illuminate\Http\Request;
use App\Notifications\CharityCreatedNotification;

class CharityController extends Controller
{

    protected ?string $notificationClass = CharityCreatedNotification::class;
    protected $user;
    protected $relModels;
    protected $dropDownData;
    protected $charities;

    public function __construct(charity $charities)
    {
        $this->charities = $charities;
        $this->relModels = ['medias'];

        parent::__construct($this->charities, false, [], $this->relModels);
    }

    public function filter(Request $request)
    {
        // dd($request);
        $search = $request->input('search');

        $charity = $this->charities->filterByName($search, $this->relModels);

        return view('charity.index', compact('charity'));
    }
}
