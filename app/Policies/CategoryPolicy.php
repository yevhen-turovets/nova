<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('viewAnyCategory');
    }

    public function view(User $user, Category $category)
    {
        return $user->hasPermissionTo('viewCategory');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('createCategory');
    }

    public function update(User $user, Category $category)
    {
        return $user->hasPermissionTo('updateCategory');
    }

    public function delete(User $user, Category $category)
    {
        return $user->hasPermissionTo('deleteCategory');
    }

    public function restore(User $user, Category $category)
    {
        return $user->hasPermissionTo('restoreCategory');
    }

    public function forceDelete(User $user, Category $category)
    {
        return $user->hasPermissionTo('forceDeleteCategory');
    }
}
