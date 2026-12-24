<?php

namespace App\Policies;

use App\Support\RoleAccess;

class ProjectPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(
            RoleAccess::MANAGEMENT,
            RoleAccess::PROJECTS,
            RoleAccess::ACCOUNTS
        );
    }

    protected function createRoles(): array
    {
        return RoleAccess::PROJECTS;
    }

    protected function updateRoles(): array
    {
        return RoleAccess::combine(RoleAccess::PROJECTS, RoleAccess::ACCOUNTS);
    }
}
