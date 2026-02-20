<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->isDefaultAdmin() || $user->isSuperAdmin();
    }

    public function view(User $user, User $targetUser)
    {
        return $user->hasPermissionTo('viewUser');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('createUser');
    }

    public function update(User $user, User $targetUser)
    {
        return $user->hasPermissionTo('updateUser');
    }

    public function delete(User $user, User $targetUser)
    {
        return $user->hasPermissionTo('deleteUser');
    }

    public function restore(User $user, User $targetUser)
    {
        return $user->hasPermissionTo('restoreUser');
    }

    public function forceDelete(User $user, User $targetUser)
    {
        return $user->hasPermissionTo('forceDeleteUser');
    }
}
