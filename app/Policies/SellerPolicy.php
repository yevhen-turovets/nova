<?php
namespace App\Policies;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SellerPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the given seller profile can be viewed by the user.
     */
    public function view(User $user, Seller $seller)
    {
        return $user->id === $seller->user_id;
    }

    /**
     * Determine if the given seller profile can be updated by the user.
     */
    public function update(User $user, Seller $seller)
    {
        $currentSeller = Seller::where('user_id', $user->id)->first();

        if (!$currentSeller) {
            return false;
        }

        $isSubSeller = Seller::where('works_for_supplier_id', $currentSeller->id)->where('id', $seller->id)->exists();
        
        return $user->id === $seller->user_id || $isSubSeller;
    }
}
