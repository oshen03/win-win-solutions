<?php

namespace App\Policies;

use App\Support\RoleAccess;

class ExpenseVoucherPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::ALL_STAFF;
    }

    protected function createRoles(): array
    {
        return RoleAccess::ALL_STAFF;
    }

    protected function updateRoles(): array
    {
        return RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::CASHIER);
    }
}
