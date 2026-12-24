<?php

namespace App\Policies;

use App\Support\RoleAccess;

class CustomerPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::ALL_STAFF;
    }

    protected function createRoles(): array
    {
        return RoleAccess::combine(
            RoleAccess::MANAGEMENT,
            RoleAccess::SALES,
            RoleAccess::CASHIER,
            RoleAccess::LEGAL
        );
    }

    protected function updateRoles(): array
    {
        return $this->createRoles();
    }
}
