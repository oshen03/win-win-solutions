<?php

namespace App\Policies;

use App\Support\RoleAccess;

class StaffLeavePolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::ACCOUNTS);
    }
}
