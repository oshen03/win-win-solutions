<?php

namespace App\Policies;

use App\Support\RoleAccess;

class ChequeRegisterPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::CASHIER);
    }

    protected function createRoles(): array
    {
        return RoleAccess::CASHIER;
    }

    protected function updateRoles(): array
    {
        return RoleAccess::CASHIER;
    }
}
