<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ApiKey;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApiKeyPolicy
{
    use HandlesAuthorization;

    /**
     * Опреділяє, чи може користувач переглядати список API-ключів
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('viewAnyApiKey');
    }

    /**
     * Опреділяє, чи може користувач переглядати конкретний API-ключ
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApiKey  $apiKey
     * @return bool
     */
    public function view(User $user, ApiKey $apiKey)
    {
        return $user->hasPermissionTo('viewApiKey');
    }

    /**
     * Опреділяє, чи може користувач створювати новий API-ключ
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('createApiKey');
    }

    /**
     * Опреділяє, чи може користувач оновлювати API-ключ
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApiKey  $apiKey
     * @return bool
     */
    public function update(User $user, ApiKey $apiKey)
    {
        return $user->hasPermissionTo('updateApiKey');
    }

    /**
     * Опреділяє, чи може користувач видаляти API-ключ
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApiKey  $apiKey
     * @return bool
     */
    public function delete(User $user, ApiKey $apiKey)
    {
        return $user->hasPermissionTo('deleteApiKey');
    }

    /**
     * Опреділяє, чи може користувач відновлювати API-ключ
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApiKey  $apiKey
     * @return bool
     */
    public function restore(User $user, ApiKey $apiKey)
    {
        return $user->hasPermissionTo('restoreApiKey');
    }

    /**
     * Опреділяє, чи може користувач повністю видаляти API-ключ
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApiKey  $apiKey
     * @return bool
     */
    public function forceDelete(User $user, ApiKey $apiKey)
    {
        return $user->hasPermissionTo('forceDeleteApiKey');
    }
}
