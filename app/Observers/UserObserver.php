<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class UserObserver
{
    public function creating(User $user)
    {
        if ($user->email === 'test@example.com' || app()->runningInConsole()) {
            return;
        }

        if (!Role::where('name', 'admin')->exists() || !Role::where('name', 'super-admin')->exists()) {
            return;
        }

        $user->password = Hash::make(Str::random(16));

        if (!User::isCreatingFromSeller()) {
            $user->is_admin = 1;

            if ($user->is_superadmin) {
                $user->assignRole('super-admin');
            } else {
                $user->assignRole('admin');
                $user->givePermissionTo('updateUser');
            }
        }
    }

    public function created(User $user)
    {
        if (!app()->runningInConsole() && !User::isCreatingFromSeller()) {
            try {
                $user->sendInvitedEmail($user->name, $user->email);
            } catch (\Throwable $e) {
                Log::error('Issue with sending email: ' . $e->getMessage());
            }
        }
    }

    public function updating(User $user)
    {
        if ($user->email === 'test@example.com') {
            return;
        }

        if ($user->isDirty('is_superadmin')) {
            if (!Role::where('name', 'super-admin')->exists() || !Role::where('name', 'admin')->exists()) {
                return;
            }

            if ($user->is_superadmin) {
                $user->syncRoles(['super-admin']);
            } else {
                $user->syncRoles(['admin']);
                $user->givePermissionTo('updateUser');
            }
        }
    }

   
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
