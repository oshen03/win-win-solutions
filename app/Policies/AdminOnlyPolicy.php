<?php

namespace App\Policies;

use App\Support\RoleAccess;

class AdminOnlyPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::ADMIN;
    }
}
