<?php

namespace App\Policies;

use App\Support\RoleAccess;

class ProjectReservationPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(
            RoleAccess::MANAGEMENT,
            RoleAccess::SALES,
            RoleAccess::CASHIER,
            RoleAccess::LEGAL
        );
    }

    protected function createRoles(): array
    {
        return RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::SALES);
    }

    protected function updateRoles(): array
    {
        return RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::SALES, RoleAccess::LEGAL);
    }
}
