<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use App\Support\RoleAccess;
use Filament\Resources\Pages\CreateRecord;
use Spatie\Permission\Models\Role;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function beforeCreate(): void
    {
        $actor = auth()->user();
        $roleIds = array_filter((array) ($this->data['roles'] ?? []));
        $roleNames = Role::query()->whereIn('id', $roleIds)->pluck('name')->all();

        if (! RoleAccess::canAssignRoles($actor, $roleNames)) {
            abort(403, 'You are not authorized to assign one or more of the selected roles.');
        }
    }

    protected function afterCreate(): void
    {
        $record = $this->getRecord();
        $actor = auth()->user();

        if ($record instanceof User && $actor instanceof User) {
            activity('auth')
                ->causedBy($actor)
                ->performedOn($record)
                ->event('user_created')
                ->withProperties([
                    'target_email' => $record->email,
                    'roles' => $record->getRoleNames()->values()->all(),
                    'ip' => request()?->ip(),
                ])
                ->log("Created user account for {$record->email}");
        }
    }
}
