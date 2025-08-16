<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * View any users.
     */
    public function viewAny(User $authUser): bool
    {
        return true; // Or: return $authUser->hasPermissionTo('user.view');
    }

    /**
     * View a specific user.
     */
    public function view(User $authUser, User $user): bool
    {
        return $authUser->id === $user->id
            || $authUser->hasRole(['Admin', 'Editor'])
            || $authUser->hasPermissionTo('user.view');
    }

    /**
     * Create users.
     */
    public function create(User $authUser): bool
    {
        return $authUser->hasPermissionTo('user.create');
    }

    /**
     * Update user.
     */
    public function update(User $authUser, User $user): bool
    {
        return $authUser->hasRole('Admin')
            || $authUser->hasPermissionTo('user.update');
    }

    /**
     * Delete user.
     */

    public function delete(User $authUser, User $user): bool
    {
        // dd($user);
        return (
            $authUser->hasRole('Admin')
            // && !$user->hasRole('Admin')
            || $authUser->hasPermissionTo('user.delete')
        );
    }

    /**
     * Restore user.
     */
    public function restore(User $authUser, User $user): bool
    {
        return false;
    }

    /**
     * Force delete user.
     */
    public function forceDelete(User $authUser, User $user): bool
    {
        return false;
    }
}
