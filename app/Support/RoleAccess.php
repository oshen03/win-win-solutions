<?php

namespace App\Support;

use App\Models\StaffProfile;
use App\Models\User;

class RoleAccess
{
    public const SUPER_ADMIN = [
        'Super Admin',
    ];

    public const PRIVILEGED_ROLES = [
        'Super Admin',
        'Director',
    ];

    /**
     * Strict Chain of Responsibility numeric rank map.
     *
     * Actors may only manage targets with strictly lower rank (actorRank > targetRank).
     *
     * @var array<string, int>
     */
    public const ROLE_RANKS = [
        'Super Admin' => 100,
        'Director' => 80,
        'Branch Manager' => 60,
        'Manager Accounts' => 60,
        'Accounts Manager' => 60,
        'Project Officer' => 40,
        'Legal Officer' => 40,
        'Brokering Agent' => 20,
        'Sales Officer' => 20,
        'Cashier' => 20,
    ];

    public const ADMIN = [
        'Super Admin',
        'Director',
    ];

    public const MANAGEMENT = [
        'Super Admin',
        'Director',
        'Branch Manager',
    ];

    public const ACCOUNTS = [
        'Super Admin',
        'Director',
        'Manager Accounts',
        'Accounts Manager',
    ];

    public const CASHIER = [
        'Super Admin',
        'Director',
        'Manager Accounts',
        'Accounts Manager',
        'Cashier',
    ];

    public const SALES = [
        'Super Admin',
        'Director',
        'Branch Manager',
        'Sales Officer',
        'Brokering Agent',
    ];

    public const PROJECTS = [
        'Super Admin',
        'Director',
        'Branch Manager',
        'Project Officer',
    ];

    public const LEGAL = [
        'Super Admin',
        'Director',
        'Branch Manager',
        'Legal Officer',
    ];

    public const ALL_STAFF = [
        'Super Admin',
        'Director',
        'Branch Manager',
        'Manager Accounts',
        'Accounts Manager',
        'Cashier',
        'Project Officer',
        'Sales Officer',
        'Brokering Agent',
        'Legal Officer',
    ];

    /**
     * All canonical roles seeded for the admin panel.
     *
     * @return list<string>
     */
    public static function canonicalRoles(): array
    {
        return [
            'Super Admin',
            'Director',
            'Branch Manager',
            'Manager Accounts',
            'Cashier',
            'Project Officer',
            'Sales Officer',
            'Brokering Agent',
            'Legal Officer',
        ];
    }

    /**
     * Check if a user holds at least one of the allowed roles.
     *
     * @param  array<int, string>  $roles
     */
    public static function hasAny(?User $user, array $roles): bool
    {
        if (! $user || ! $user->is_active) {
            return false;
        }

        return $user->hasAnyRole($roles);
    }

    /**
     * True only for active Super Admin users.
     */
    public static function isSuperAdmin(?User $user): bool
    {
        return self::hasAny($user, self::SUPER_ADMIN);
    }

    /**
     * True for active Super Admin or Director users.
     */
    public static function isPrivileged(?User $user): bool
    {
        return self::hasAny($user, self::PRIVILEGED_ROLES);
    }

    /**
     * Numeric rank for a single role name (0 if unrecognized).
     */
    public static function roleRank(?string $roleName): int
    {
        if ($roleName === null || $roleName === '') {
            return 0;
        }

        return self::ROLE_RANKS[$roleName] ?? 0;
    }

    /**
     * Highest numeric rank among a user's assigned roles, regardless of active status.
     * Used for target protection so deactivated peers/superiors cannot be hijacked.
     */
    public static function userRoleRank(?User $user): int
    {
        if (! $user) {
            return 0;
        }

        $highest = 0;
        foreach ($user->getRoleNames() as $roleName) {
            $highest = max($highest, self::roleRank((string) $roleName));
        }

        return $highest;
    }

    /**
     * Effective operational rank of an acting user (0 if missing or inactive).
     */
    public static function rank(?User $user): int
    {
        if (! $user || ! $user->is_active) {
            return 0;
        }

        return self::userRoleRank($user);
    }

    /**
     * Chain of Responsibility check: actor may manage another user only if strictly higher ranked.
     */
    public static function canManageUser(?User $actor, ?User $target): bool
    {
        if (! $actor || ! $actor->is_active || ! $target) {
            return false;
        }

        if ($actor->is($target)) {
            return false;
        }

        $actorRank = self::rank($actor);

        return $actorRank > 0 && $actorRank > self::userRoleRank($target);
    }

    /**
     * Credential management (changing password, changing login email, or triggering admin password reset)
     * for another user is strictly restricted to Super Admin acting on a lower-ranked account.
     */
    public static function canManageCredentials(?User $actor, ?User $target = null): bool
    {
        if (! self::isSuperAdmin($actor)) {
            return false;
        }

        if ($target === null) {
            return true;
        }

        return self::canManageUser($actor, $target);
    }

    /**
     * Deleting another user requires strictly higher rank and never allows self-deletion.
     */
    public static function canDeleteUser(?User $actor, ?User $target): bool
    {
        return self::canManageUser($actor, $target);
    }

    /**
     * Chain of Responsibility check for editing a StaffProfile.
     * Unlinked staff (no ERP user) have target rank 0 and can be managed by any HR/management role.
     * Linked staff require strictly higher rank than the linked user (Super Admin may also edit own profile).
     */
    public static function canManageStaffProfile(?User $actor, StaffProfile $profile): bool
    {
        if (! self::hasAny($actor, self::combine(self::MANAGEMENT, self::ACCOUNTS))) {
            return false;
        }

        if ($profile->user_id === null) {
            return true;
        }

        if ($actor && (int) $profile->user_id === (int) $actor->getKey()) {
            return self::isSuperAdmin($actor);
        }

        $linkedUser = $profile->relationLoaded('user')
            ? $profile->user
            : $profile->user()->first();

        if (! $linkedUser) {
            return true;
        }

        return self::canManageUser($actor, $linkedUser);
    }

    /**
     * Role names the actor is allowed to assign when creating or updating accounts.
     * Super Admin may assign all canonical roles; all other actors may only assign strictly lower-ranked roles.
     *
     * @return list<string>
     */
    public static function assignableRolesFor(?User $actor): array
    {
        if (! $actor || ! $actor->is_active) {
            return [];
        }

        if (self::isSuperAdmin($actor)) {
            return array_values(array_unique(array_keys(self::ROLE_RANKS)));
        }

        $actorRank = self::rank($actor);

        if ($actorRank <= 0) {
            return [];
        }

        $allowed = [];
        foreach (self::ROLE_RANKS as $roleName => $rank) {
            if ($rank < $actorRank) {
                $allowed[] = $roleName;
            }
        }

        return $allowed;
    }

    /**
     * Validate that every requested role name is assignable by the actor.
     *
     * @param  array<int, string>  $roleNames
     */
    public static function canAssignRoles(?User $actor, array $roleNames): bool
    {
        if (! $actor || ! $actor->is_active || $roleNames === []) {
            return false;
        }

        $allowed = self::assignableRolesFor($actor);

        foreach ($roleNames as $roleName) {
            if (! in_array((string) $roleName, $allowed, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Merge multiple role arrays into a unique flat list.
     *
     * @param  array<int, string>  ...$groups
     * @return list<string>
     */
    public static function combine(array ...$groups): array
    {
        return array_values(array_unique(array_merge(...$groups)));
    }
}
