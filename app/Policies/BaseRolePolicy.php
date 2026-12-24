<?php

namespace App\Policies;

use App\Models\User;
use App\Support\RoleAccess;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRolePolicy
{
    /**
     * @return list<string>
     */
    abstract protected function viewRoles(): array;

    /**
     * @return list<string>
     */
    protected function createRoles(): array
    {
        return $this->viewRoles();
    }

    /**
     * @return list<string>
     */
    protected function updateRoles(): array
    {
        return $this->createRoles();
    }

    /**
     * @return list<string>
     */
    protected function deleteRoles(): array
    {
        return RoleAccess::ADMIN;
    }

    public function viewAny(User $user): bool
    {
        return RoleAccess::hasAny($user, $this->viewRoles());
    }

    public function view(User $user, Model $model): bool
    {
        return RoleAccess::hasAny($user, $this->viewRoles());
    }

    public function create(User $user): bool
    {
        return RoleAccess::hasAny($user, $this->createRoles());
    }

    public function update(User $user, Model $model): bool
    {
        return RoleAccess::hasAny($user, $this->updateRoles());
    }

    public function delete(User $user, Model $model): bool
    {
        return RoleAccess::hasAny($user, $this->deleteRoles());
    }

    public function deleteAny(User $user): bool
    {
        return RoleAccess::hasAny($user, $this->deleteRoles());
    }

    public function restore(User $user, Model $model): bool
    {
        return RoleAccess::hasAny($user, $this->deleteRoles());
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return RoleAccess::hasAny($user, $this->deleteRoles());
    }
}
