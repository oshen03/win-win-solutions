<?php

namespace App\Policies;

use App\Models\StaffProfile;
use App\Models\User;
use App\Support\RoleAccess;
use Illuminate\Database\Eloquent\Model;

class StaffProfilePolicy extends BaseRolePolicy
{
    protected function viewRoles(): array
    {
        return RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::ACCOUNTS);
    }

    public function update(User $user, Model $model): bool
    {
        if (! $model instanceof StaffProfile) {
            return false;
        }

        return RoleAccess::canManageStaffProfile($user, $model);
    }

    public function delete(User $user, Model $model): bool
    {
        if (! RoleAccess::hasAny($user, RoleAccess::ADMIN) || ! $model instanceof StaffProfile) {
            return false;
        }

        if ($model->user_id !== null && (int) $model->user_id === (int) $user->getKey()) {
            return false;
        }

        return RoleAccess::canManageStaffProfile($user, $model);
    }

    public function deleteAny(User $user): bool
    {
        return RoleAccess::isSuperAdmin($user);
    }

    public function restore(User $user, Model $model): bool
    {
        return $this->delete($user, $model);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $this->delete($user, $model);
    }
}
