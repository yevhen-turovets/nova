<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('viewAnyOrder');
    }

    public function view(User $user, Order $order)
    {
        return $user->hasPermissionTo('viewOrder');
    }

    public function create(User $user)
    {
        return $user->hasPermissionTo('createOrder');
    }

    public function update(User $user, Order $order)
    {
        return $user->hasPermissionTo('updateOrder');
    }

    public function delete(User $user, Order $order)
    {
        return $user->hasPermissionTo('deleteOrder');
    }

    public function restore(User $user, Order $order)
    {
        return $user->hasPermissionTo('restoreOrder');
    }

    public function forceDelete(User $user, Order $order)
    {
        return $user->hasPermissionTo('forceDeleteOrder');
    }
}
