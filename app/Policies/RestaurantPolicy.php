<?php

namespace App\Policies;

use App\Models\Restaurant;
use App\Models\User;

class RestaurantPolicy
{
    /**
     * Determine if the user can create a restaurant.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can update a restaurant.
     */
    public function update(User $user, Restaurant $restaurant): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can delete a restaurant.
     */
    public function delete(User $user, Restaurant $restaurant): bool
    {
        return $user->role === 'admin';
    }
}
