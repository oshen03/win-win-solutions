<?php

namespace App\Filament\Resources\StaffProfileResource\Pages;

use App\Filament\Resources\StaffProfileResource;
use App\Models\User;
use App\Support\RoleAccess;
use Filament\Resources\Pages\CreateRecord;

class CreateStaffProfile extends CreateRecord
{
    protected static string $resource = StaffProfileResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $actor = auth()->user();
        $userId = $data['user_id'] ?? null;

        if ($userId && ! RoleAccess::isSuperAdmin($actor)) {
            $targetUser = User::find($userId);

            if ($targetUser && ! RoleAccess::canManageUser($actor, $targetUser)) {
                abort(403, 'You cannot link a staff profile to an equal or higher-ranked user account.');
            }
        }

        return $data;
    }
}
