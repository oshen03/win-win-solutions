<?php

namespace App\Policies;

use App\Support\RoleAccess;

class DeedTransferPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(
            RoleAccess::MANAGEMENT,
            RoleAccess::LEGAL,
            RoleAccess::ACCOUNTS,
            RoleAccess::SALES
        );
    }

    protected function createRoles(): array
    {
        return RoleAccess::LEGAL;
    }

    protected function updateRoles(): array
    {
        return RoleAccess::LEGAL;
    }
}
