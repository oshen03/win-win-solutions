<?php

namespace App\Policies;

use App\Support\RoleAccess;

class StaffSalaryAdvancePolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::ACCOUNTS;
    }
}
