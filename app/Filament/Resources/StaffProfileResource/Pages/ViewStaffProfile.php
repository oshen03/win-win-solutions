<?php

namespace App\Filament\Resources\StaffProfileResource\Pages;

use App\Filament\Resources\StaffProfileResource;
use App\Models\StaffProfile;
use App\Support\RoleAccess;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Spatie\Permission\Models\Role;

class ViewStaffProfile extends ViewRecord
{
    protected static string $resource = StaffProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('create_erp_login')
                ->label('Create / Link ERP Login')
                ->icon('heroicon-o-shield-check')
                ->color('info')
                ->visible(function (): bool {
                    /** @var StaffProfile $record */
                    $record = $this->getRecord();

                    return $record->user_id === null
                        && RoleAccess::hasAny(auth()->user(), RoleAccess::ADMIN)
                        && RoleAccess::canManageStaffProfile(auth()->user(), $record);
                })
                ->authorize(function (): bool {
                    /** @var StaffProfile $record */
                    $record = $this->getRecord();

                    return RoleAccess::hasAny(auth()->user(), RoleAccess::ADMIN)
                        && RoleAccess::canManageStaffProfile(auth()->user(), $record);
                })
                ->form(fn (): array => [
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->default($this->getRecord()->personal_email ?: strtolower($this->getRecord()->employee_code) . '@winwinsolutions.lk')
                        ->unique('users', 'email'),
                    Forms\Components\TextInput::make('password')
                        ->password()
                        ->revealable()
                        ->required()
                        ->minLength(8),
                    Forms\Components\Select::make('role')
                        ->label('Assign ERP Role')
                        ->options(fn (): array => Role::query()
                            ->whereIn('name', RoleAccess::assignableRolesFor(auth()->user()))
                            ->pluck('name', 'name')
                            ->all())
                        ->default('Project Officer')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    /** @var StaffProfile $record */
                    $record = $this->getRecord();
                    StaffProfileResource::provisionErpLogin($record, $data);
                    Notification::make()->title('ERP Login Created & Linked')->success()->send();
                }),
            Actions\EditAction::make(),
        ];
    }
}
