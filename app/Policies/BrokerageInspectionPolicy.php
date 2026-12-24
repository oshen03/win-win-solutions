<?php

namespace App\Policies;

use App\Support\RoleAccess;

class BrokerageInspectionPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::SALES;
    }
}
