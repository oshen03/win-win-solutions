<?php

namespace App\Policies;

use App\Support\RoleAccess;

class BrokerageCommissionPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(RoleAccess::SALES, RoleAccess::ACCOUNTS);
    }
}
