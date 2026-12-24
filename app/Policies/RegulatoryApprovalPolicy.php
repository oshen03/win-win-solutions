<?php

namespace App\Policies;

use App\Support\RoleAccess;

class RegulatoryApprovalPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(RoleAccess::PROJECTS, RoleAccess::LEGAL);
    }
}
