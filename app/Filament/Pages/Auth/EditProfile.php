<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Support\RoleAccess;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class EditProfile extends BaseEditProfile
{
    private bool $passwordWasUpdated = false;

    public static function getLabel(): string
    {
        return 'My Profile';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Account Details')
                    ->description('Your ERP account information and assigned access level.')
                    ->icon('heroicon-o-user-circle')
                    ->columns(2)
                    ->schema([
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->maxLength(30)
                            ->placeholder('07X XXXXXXX'),
                        TextInput::make('designation')
                            ->label('Designation')
                            ->maxLength(120)
                            ->disabled(fn (): bool => ! RoleAccess::isSuperAdmin($this->getAuthUser()))
                            ->dehydrated(fn (): bool => RoleAccess::isSuperAdmin($this->getAuthUser())),
                        Placeholder::make('branch_display')
                            ->label('Assigned Branch')
                            ->content(fn (): string => (string) ($this->getAuthUser()?->branch ?: 'Head Office')),
                        Placeholder::make('roles_display')
                            ->label('Assigned Roles')
                            ->content(function (): string {
                                $roles = $this->getAuthUser()?->getRoleNames()->values()->all() ?? [];

                                return $roles !== [] ? implode(', ', $roles) : 'No role assigned';
                            }),
                    ]),

                Section::make('Change Password')
                    ->description('Leave blank unless you want to update your password. Current password verification is required.')
                    ->icon('heroicon-o-lock-closed')
                    ->collapsible()
                    ->collapsed()
                    ->columns(1)
                    ->schema([
                        $this->getCurrentPasswordFormComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ]),
            ]);
    }

    protected function getEmailFormComponent(): Component
    {
        $isSuperAdmin = fn (): bool => RoleAccess::isSuperAdmin($this->getAuthUser());

        return parent::getEmailFormComponent()
            ->disabled(fn (): bool => ! $isSuperAdmin())
            ->dehydrated(fn (): bool => $isSuperAdmin())
            ->helperText(fn (): ?string => $isSuperAdmin()
                ? null
                : 'Login email can only be changed by a Super Admin.');
    }

    protected function getCurrentPasswordFormComponent(): Component
    {
        return TextInput::make('current_password')
            ->label('Current Password')
            ->password()
            ->revealable(filament()->arePasswordsRevealable())
            ->autocomplete('current-password')
            ->currentPassword()
            ->required(fn (Get $get): bool => filled($get('password')))
            ->visible(fn (Get $get): bool => filled($get('password')))
            ->dehydrated(false)
            ->helperText('Required to confirm your identity before changing your password.');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = $this->getAuthUser();

        if (! RoleAccess::isSuperAdmin($user)) {
            unset($data['email'], $data['designation']);
        }

        $this->passwordWasUpdated = array_key_exists('password', $data) && filled($data['password']);

        if ($this->passwordWasUpdated) {
            $currentPassword = (string) ($this->data['current_password'] ?? '');

            if ($currentPassword === '' || ! Hash::check($currentPassword, (string) $user?->getAuthPassword())) {
                throw ValidationException::withMessages([
                    'data.current_password' => 'The current password is incorrect.',
                ]);
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->data['current_password'] = null;

        if ($this->passwordWasUpdated) {
            $user = $this->getAuthUser();

            if ($user instanceof User) {
                activity('auth')
                    ->causedBy($user)
                    ->performedOn($user)
                    ->event('own_password_changed')
                    ->withProperties([
                        'ip' => request()?->ip(),
                    ])
                    ->log('User changed their own password via profile');
            }
        }
    }

    private function getAuthUser(): ?User
    {
        $user = $this->getUser();

        return $user instanceof User ? $user : null;
    }
}
