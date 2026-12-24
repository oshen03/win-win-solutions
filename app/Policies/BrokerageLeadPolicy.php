<?php

namespace App\Policies;

use App\Support\RoleAccess;

class BrokerageLeadPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::SALES;
    }
}
