<?php

namespace App\Policies;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CampaignPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['Admin', 'Editor']) || $user->hasPermissionTo('campaign.view');
    }

    public function view(User $user, Campaign $campaign): bool
    {
        return $user->hasRole(['Admin', 'Editor']) || $user->hasPermissionTo('campaign.view');
    }

    // public function create(User $user): bool
    // {
    //     return $user->hasRole('Admin') || $user->hasPermissionTo('campaign.create');
    // }

    public function update(User $user, Campaign $campaign): bool
    {
        return $user->hasRole(['Admin', 'Editor']) || $user->hasPermissionTo('campaign.update');
    }

    public function delete(User $user, Campaign $campaign): bool
    {
        return $user->hasRole('Admin') || $user->hasPermissionTo('campaign.delete');
    }

    public function restore(User $user, Campaign $campaign): bool
    {
        return false;
    }

    public function forceDelete(User $user, Campaign $campaign): bool
    {
        return false;
    }

    public function approve(User $user, Campaign $campaign): bool
    {
        return $user->hasRole('Admin');
    }

}
