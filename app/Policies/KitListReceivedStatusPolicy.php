<?php

namespace App\Policies;

use App\Models\KitListReceivedStatus;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class KitListReceivedStatusPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, KitListReceivedStatus $kitListReceivedStatus): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, KitListReceivedStatus $kitListReceivedStatus): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, KitListReceivedStatus $kitListReceivedStatus): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, KitListReceivedStatus $kitListReceivedStatus): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, KitListReceivedStatus $kitListReceivedStatus): bool
    {
        return false;
    }
}
