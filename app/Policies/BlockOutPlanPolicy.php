<?php

namespace App\Policies;

use App\Support\RoleAccess;

class BlockOutPlanPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::PROJECTS;
    }
}
