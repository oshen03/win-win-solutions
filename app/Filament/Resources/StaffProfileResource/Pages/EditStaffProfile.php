<?php

namespace App\Filament\Resources\StaffProfileResource\Pages;

use App\Filament\Resources\StaffProfileResource;
use App\Models\StaffProfile;
use App\Models\User;
use App\Support\RoleAccess;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStaffProfile extends EditRecord
{
    protected static string $resource = StaffProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\ViewAction::make(), Actions\DeleteAction::make()];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $actor = auth()->user();
        /** @var StaffProfile $record */
        $record = $this->getRecord();

        if (! RoleAccess::canManageStaffProfile($actor, $record)) {
            abort(403, 'You are not authorized to edit this staff profile.');
        }

        $newUserId = $data['user_id'] ?? null;
        if (! RoleAccess::isSuperAdmin($actor) && (int) $newUserId !== (int) $record->user_id) {
            if ($newUserId) {
                $targetUser = User::find($newUserId);
                if ($targetUser && ! RoleAccess::canManageUser($actor, $targetUser)) {
                    abort(403, 'You cannot link a staff profile to an equal or higher-ranked user account.');
                }
            }
        }

        return $data;
    }
}
