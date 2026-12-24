<?php

namespace App\Policies;

use App\Support\RoleAccess;

class ServiceContractPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(RoleAccess::PROJECTS, RoleAccess::ACCOUNTS);
    }

    protected function createRoles(): array
    {
        return RoleAccess::PROJECTS;
    }
}
