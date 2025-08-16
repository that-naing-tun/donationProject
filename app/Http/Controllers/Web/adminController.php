<?php

namespace App\Http\Controllers\Web;

use App\Models\User;
use App\Services\campaigns;
use App\Services\donations;
use App\Services\users;
use App\Traits\HasMessage;
use Illuminate\Http\Request;
use App\Services\configFiles;
use App\Traits\HasCustomVariables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;


class adminController extends Controller
{
    // use HasCustomVariables;
    // use HasMessage;
    protected $user;
    protected $campaign;
    protected $donation;
    protected $relModels;
    public function __construct(users $user, campaigns $campaign, donations $donation)
    {
        // $this->initCustomVariables();
        // $this->initCustomMessages();
        // dd($this->PERMISSIONS);

        $this->user = $user;
        $this->campaign = $campaign;
        $this->donation = $donation;
        $this->relModels = ['roles', 'permissions'];
        parent::__construct($user, true, $this->relModels);
        // dd($this->customVariables->ADMIN,
        //     $this->customMessages->getMessage($this->customVariables->CR_SUCC),
        //     $this->customMessages->getAllMessages()
        // );
        /* $this->TRUE means , tell the parent controller that call is
           coming from admin controller */
    }

    public function assignPermissions(Request $request)
    {
        $user = $this->user->findById($request->user_id);
        $this->syncOrDetach($user, $this->customVariables->ROLES, $request->roles);
        // Handle sync/detach for permissions
        foreach ($user->roles as $role) {
            $this->syncOrDetach($role, $this->customVariables->PERMISSIONS, $request->permissions);
        }

        $this->invalidateCache();
        // Redirect back with a success message
        return redirect()->route('admin.index')->with(
            'success',
            $this->customMessages->getMessage($this->customVariables->ROLE_PERM_ASSIGN)
        );
    }

    private function syncOrDetach($model, $relationship, $newIds)
    {
        if (empty($newIds)) {
            return; // If no new IDs provided, no need to do anything
        }
        // Get the current IDs from the relationship
        $currentIds = $model->{$relationship}->pluck('id')->toArray();
        // If the current IDs are different from the new ones, sync, else detach
        $this->user->syncOrDetachRelationship(
            $model,
            $relationship,
            $newIds,
            $currentIds !== $newIds  // Sync if IDs are different, otherwise detach
        );
        $this->invalidateCache();
    }


    public function deleteUser($userId)
    {
        // Start a database transaction to ensure atomicity
        // ACID
        DB::beginTransaction();

        try {
            // Find the user by ID
            $user = $this->user->findById($userId);
            $this->user->syncOrDetachRelationship($user, $this->customVariables->ROLES, [], false);
            $this->user->syncOrDetachRelationship($user, $this->customVariables->PERMISSIONS, [], false);
            $user->delete();
            DB::commit();
            $this->invalidateCache();
            return redirect()->route('admin.index')->with(
                'success',
                $this->customMessages->getMessage($this->customVariables->USER_ROLE_PERM_DEL)
            );
        } catch (\Exception $e) { // Rollback the transaction if anything goes wrong
            DB::rollBack();
            Log::error('Error deleting user: ' . $e->getMessage());
            return response()->json(['error' => $this->customMessages->getMessage($this->customVariables->ACT_FAIL)], 500);
        }
    }
    public function totalCount()
    {
        $stats = $this->user->getDashboardStats();
        $recentUsers = $this->user->getRecentUsers();
        $recentDonations = $this->donation->getRecentDonations();
        $campaignChart = $this->campaign->getMonthlyCampaignCounts();
        $donationChart = $this->donation->getMonthlyDonationAmounts();
        return view('dashboard', compact('stats','recentUsers', 'campaignChart', 'donationChart','recentDonations'));
    }


}
