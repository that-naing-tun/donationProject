<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     * This supports both old (no $category) and new style.
     */
    public function view(User $user, Category $category): bool
    {
        return $user->hasRole(['Admin', 'Editor']) ||
               $user->hasPermissionTo('category.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('Admin') ||
               $user->hasPermissionTo('category.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->hasRole(['Admin', 'Editor']) ||
               $user->hasPermissionTo('category.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Category $category ): bool
    {
        // dd($category);
        return $user->hasRole(['Admin', 'Editor']) ||
               $user->hasPermissionTo('category.delete');
    }

    /**
     * Restore is disabled.
     */
    public function restore(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Force delete is disabled.
     */
    public function forceDelete(User $user, Category $category): bool
    {
        return false;
    }
}
