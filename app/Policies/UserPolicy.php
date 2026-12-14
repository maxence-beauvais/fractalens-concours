<?php

namespace App\Policies;

use App\Models\User;

/**
 * Authorization rules about the users' profiles.
 */
class UserPolicy
{
    /**
     * An administrator is allowed to perform any action on any profile.
     * Returning null lets the other methods of the policy decide.
     */
    public function before(User $user, string $ability): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    /**
     * Determine whether the user can update the given profile:
     * only the owner of the profile is allowed to (or an administrator).
     */
    public function update(User $user, User $model): bool
    {
        return $user->is($model);
    }
}
