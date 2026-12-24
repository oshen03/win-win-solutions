<?php

namespace App\Policies;

use App\Support\RoleAccess;

class CustomerLetterPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(
            RoleAccess::MANAGEMENT,
            RoleAccess::LEGAL,
            RoleAccess::CASHIER,
            RoleAccess::SALES
        );
    }

    protected function createRoles(): array
    {
        return RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::LEGAL, RoleAccess::CASHIER);
    }

    protected function updateRoles(): array
    {
        return $this->createRoles();
    }
}
