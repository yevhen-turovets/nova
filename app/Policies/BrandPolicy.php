<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Brand;
use Illuminate\Auth\Access\HandlesAuthorization;

class BrandPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
       return true;
        return $user->hasPermissionTo('viewAnyBrand');
    }

    public function view(User $user, Brand $brand)
    {
        return $user->hasPermissionTo('viewBrand');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('createBrand');
    }

    public function update(User $user, Brand $brand)
    {
        return $user->hasPermissionTo('updateBrand');
    }

    public function delete(User $user, Brand $brand)
    {
        return $user->hasPermissionTo('deleteBrand');
    }

    public function restore(User $user, Brand $brand)
    {
        return $user->hasPermissionTo('restoreBrand');
    }

    public function forceDelete(User $user, Brand $brand)
    {
        return $user->hasPermissionTo('forceDeleteBrand');
    }
}
