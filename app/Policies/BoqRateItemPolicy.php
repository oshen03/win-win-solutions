<?php

namespace App\Policies;

use App\Support\RoleAccess;

class BoqRateItemPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::PROJECTS;
    }
}
