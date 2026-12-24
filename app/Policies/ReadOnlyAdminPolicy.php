<?php

namespace App\Policies;

use App\Models\User;
use App\Support\RoleAccess;
use Illuminate\Database\Eloquent\Model;

class ReadOnlyAdminPolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::ADMIN;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Model $model): bool
    {
        return false;
    }

    public function delete(User $user, Model $model): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
