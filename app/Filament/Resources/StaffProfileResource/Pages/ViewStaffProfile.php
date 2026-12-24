<?php

namespace App\Filament\Resources\StaffProfileResource\Pages;

use App\Filament\Resources\StaffProfileResource;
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
                ->visible(fn (): bool => $this->getRecord()->user_id === null)
                ->form(fn (): array => [
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->default($this->getRecord()->personal_email ?: strtolower($this->getRecord()->employee_code) . '@winwinsolutions.lk')
                        ->unique('users', 'email'),
                    Forms\Components\TextInput::make('password')->password()->required()->minLength(6),
                    Forms\Components\Select::make('role')
                        ->options(fn (): array => Role::query()->pluck('name', 'name')->all())
                        ->default('Project Officer')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    StaffProfileResource::provisionErpLogin($this->getRecord(), $data);
                    Notification::make()->title('ERP Login Created & Linked')->success()->send();
                }),
            Actions\EditAction::make(),
        ];
    }
}
