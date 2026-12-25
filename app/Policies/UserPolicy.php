<?php

namespace App\Policies;

use App\Models\User;
use App\Support\RoleAccess;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return RoleAccess::hasAny($actor, RoleAccess::ADMIN);
    }

    public function view(User $actor, User $target): bool
    {
        return RoleAccess::hasAny($actor, RoleAccess::ADMIN);
    }

    public function create(User $actor): bool
    {
        return RoleAccess::hasAny($actor, RoleAccess::ADMIN);
    }

    /**
     * Strict Chain of Responsibility:
     * - Super Admin may edit strictly lower-ranked users (including Directors) and their own account
     *   (self-lockout protection enforced in UserResource & EditUser).
     * - Director may ONLY edit strictly lower-ranked users (non-credential fields only; email/password
     *   cannot be modified by non-Super-Admin). Directors cannot edit peers, Super Admins, or bypass
     *   current-password verification on their own account via UserResource.
     */
    public function update(User $actor, User $target): bool
    {
        if (! RoleAccess::hasAny($actor, RoleAccess::ADMIN)) {
            return false;
        }

        if ($actor->is($target)) {
            return RoleAccess::isSuperAdmin($actor);
        }

        return RoleAccess::canManageUser($actor, $target);
    }

    /**
     * Deleting a user requires strictly higher rank and never allows self-deletion.
     */
    public function delete(User $actor, User $target): bool
    {
        if (! RoleAccess::hasAny($actor, RoleAccess::ADMIN)) {
            return false;
        }

        return RoleAccess::canDeleteUser($actor, $target);
    }

    public function deleteAny(User $actor): bool
    {
        return RoleAccess::isSuperAdmin($actor);
    }

    public function restore(User $actor, User $target): bool
    {
        return $this->delete($actor, $target);
    }

    public function forceDelete(User $actor, User $target): bool
    {
        return $this->delete($actor, $target);
    }

    /**
     * Only Super Admin can change another user's password/email or trigger admin password reset.
     */
    public function manageCredentials(User $actor, User $target): bool
    {
        return RoleAccess::canManageCredentials($actor, $target);
    }
}
