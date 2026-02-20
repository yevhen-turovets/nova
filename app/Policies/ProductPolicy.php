<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProductPolicy
{
    use HandlesAuthorization;

    /**
     * Опреділяє, чи може користувач переглядати список продуктів
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('viewAnyProduct');
    }

    /**
     * Опреділяє, чи може користувач переглядати конкретний продукт
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Product  $product
     * @return bool
     */
    public function view(User $user, Product $product)
    {
        return $user->hasPermissionTo('viewProduct');
    }

    /**
     * Опреділяє, чи може користувач створювати новий продукт
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('createProduct');
    }

    /**
     * Опреділяє, чи може користувач оновлювати продукт
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Product  $product
     * @return bool
     */
    public function update(User $user, Product $product)
    {
        return $user->hasPermissionTo('updateProduct');
    }

    /**
     * Опреділяє, чи може користувач видаляти продукт
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Product  $product
     * @return bool
     */
    public function delete(User $user, Product $product)
    {
        return $user->hasPermissionTo('deleteProduct');
    }

    /**
     * Опреділяє, чи може користувач відновлювати продукт
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Product  $product
     * @return bool
     */
    public function restore(User $user, Product $product)
    {
        return $user->hasPermissionTo('restoreProduct');
    }

    /**
     * Опреділяє, чи може користувач повністю видаляти продукт
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Product  $product
     * @return bool
     */
    public function forceDelete(User $user, Product $product)
    {
        return $user->hasPermissionTo('forceDeleteProduct');
    }
}
