<?php

namespace App\Support;

use App\Models\User;

class RoleAccess
{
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
