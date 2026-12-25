<?php

namespace Tests\Unit;

use App\Support\RoleAccess;
use PHPUnit\Framework\TestCase;

class RoleAccessHierarchyTest extends TestCase
{
    public function test_role_rank_order_follows_strict_chain_of_responsibility(): void
    {
        $this->assertSame(100, RoleAccess::roleRank('Super Admin'));
        $this->assertSame(80, RoleAccess::roleRank('Director'));
        $this->assertSame(60, RoleAccess::roleRank('Branch Manager'));
        $this->assertSame(60, RoleAccess::roleRank('Manager Accounts'));
        $this->assertSame(60, RoleAccess::roleRank('Accounts Manager'));
        $this->assertSame(40, RoleAccess::roleRank('Project Officer'));
        $this->assertSame(40, RoleAccess::roleRank('Legal Officer'));
        $this->assertSame(20, RoleAccess::roleRank('Brokering Agent'));
        $this->assertSame(20, RoleAccess::roleRank('Sales Officer'));
        $this->assertSame(20, RoleAccess::roleRank('Cashier'));
        $this->assertSame(0, RoleAccess::roleRank('Unknown Role'));
        $this->assertSame(0, RoleAccess::roleRank(null));

        $this->assertGreaterThan(RoleAccess::roleRank('Director'), RoleAccess::roleRank('Super Admin'));
        $this->assertGreaterThan(RoleAccess::roleRank('Branch Manager'), RoleAccess::roleRank('Director'));
        $this->assertSame(RoleAccess::roleRank('Branch Manager'), RoleAccess::roleRank('Manager Accounts'));
        $this->assertGreaterThan(RoleAccess::roleRank('Project Officer'), RoleAccess::roleRank('Branch Manager'));
        $this->assertSame(RoleAccess::roleRank('Project Officer'), RoleAccess::roleRank('Legal Officer'));
        $this->assertGreaterThan(RoleAccess::roleRank('Cashier'), RoleAccess::roleRank('Project Officer'));
    }

    public function test_null_actor_has_zero_rank_and_no_assignable_roles(): void
    {
        $this->assertSame(0, RoleAccess::rank(null));
        $this->assertSame(0, RoleAccess::userRoleRank(null));
        $this->assertFalse(RoleAccess::isSuperAdmin(null));
        $this->assertFalse(RoleAccess::isPrivileged(null));
        $this->assertFalse(RoleAccess::canManageUser(null, null));
        $this->assertFalse(RoleAccess::canManageCredentials(null, null));
        $this->assertSame([], RoleAccess::assignableRolesFor(null));
        $this->assertFalse(RoleAccess::canAssignRoles(null, ['Cashier']));
    }
}
