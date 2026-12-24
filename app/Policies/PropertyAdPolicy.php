<?php

namespace App\Policies;

use App\Support\RoleAccess;

class PropertyAdPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::SALES;
    }
}
