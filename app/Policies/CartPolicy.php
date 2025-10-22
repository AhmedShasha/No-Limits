<?php

namespace App\Policies;

use App\Models\Cart;
use App\Models\Core\Admin;

class CartPolicy
{

    /**
     * Determine whether the user can view the model.
     */
    public function view(Admin $admin, Cart $cart): bool
    {
        return  $cart->owner_id === $admin->id || is_developer();
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(Admin $admin, Cart $cart): bool
    {
        return  $cart->owner_id === $admin->id || is_developer();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Admin $admin, Cart $cart): bool
    {
        return  $cart->owner_id === $admin->id || is_developer();
    }
}
