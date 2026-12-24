<?php

namespace App\Policies;

use App\Support\RoleAccess;

class BrokeragePropertyPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::SALES;
    }
}
