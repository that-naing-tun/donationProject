<?php

namespace App\Policies;

use App\Models\Charity;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CharityPolicy
{
    /**
     * Determine whether the user can view the list of charities.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['Admin', 'Editor']) || $user->hasPermissionTo('charity.view');
    }

    /**
     * Determine whether the user can view a specific charity.
     */
    public function view(User $user, Charity $charity): bool
    {
        return $user->hasRole(['Admin', 'Editor']) || $user->hasPermissionTo('charity.view');
    }

    /**
     * Determine whether the user can create charities.
     */
    // public function create(User $user): bool
    // {
    //     return $user->hasRole('Admin') || $user->hasPermissionTo('charity.create');
    // }

    /**
     * Determine whether the user can update the charity.
     */
    public function update(User $user, Charity $charity): bool
    {
        return $user->hasRole(['Admin', 'Editor']) || $user->hasPermissionTo('charity.update');
    }

    /**
     * Determine whether the user can delete the charity.
     */
    public function delete(User $user, Charity $charity): bool
    {
        return $user->hasRole('Admin') || $user->hasPermissionTo('charity.delete');
    }

    /**
     * Disable restoring charities.
     */
    public function restore(User $user, Charity $charity): bool
    {
        return false;
    }

    /**
     * Disable force-deleting charities.
     */
    public function forceDelete(User $user, Charity $charity): bool
    {
        return false;
    }

    public function approve(User $user, Charity $charity): bool
    {
        return $user->hasRole('Admin');
    }
}
