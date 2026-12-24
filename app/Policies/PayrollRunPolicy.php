<?php

namespace App\Policies;

use App\Support\RoleAccess;

class PayrollRunPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::ACCOUNTS;
    }
}
