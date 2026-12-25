<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use App\Support\RoleAccess;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Spatie\Permission\Models\Role;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    private ?string $originalEmail = null;

    /** @var list<string> */
    private array $originalRoles = [];

    private bool $passwordWasUpdated = false;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('send_password_reset')
                ->label('Send Password Reset')
                ->icon('heroicon-o-key')
                ->color('warning')
                ->visible(fn (): bool => $this->getRecord() instanceof User
                    && RoleAccess::canManageCredentials(auth()->user(), $this->getRecord())
                    && $this->getRecord()->is_active)
                ->authorize(fn (): bool => $this->getRecord() instanceof User
                    && RoleAccess::canManageCredentials(auth()->user(), $this->getRecord()))
                ->requiresConfirmation()
                ->modalHeading('Send Password Reset Email')
                ->modalDescription(fn (): string => "Send a password reset link from noreply@winwinsolutions.lk to {$this->getRecord()->email}?")
                ->action(function (): void {
                    /** @var User $record */
                    $record = $this->getRecord();
                    UserResource::sendAdminPasswordReset($record);
                }),
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Runs BEFORE Filament's saveRelationships() mutates model_has_roles.
     * Prevents any unauthorized role sync, credential tampering, or self-lockout.
     */
    protected function beforeSave(): void
    {
        $actor = auth()->user();
        /** @var User $record */
        $record = $this->getRecord();

        $allowed = $actor instanceof User && (
            $actor->is($record)
                ? RoleAccess::isSuperAdmin($actor)
                : RoleAccess::canManageUser($actor, $record)
        );

        if (! $allowed) {
            abort(403, 'You are not authorized to modify this user account.');
        }

        $this->originalEmail = $record->email;
        $this->originalRoles = $record->getRoleNames()->values()->all();

        // Credential tampering guard: ONLY Super Admin can change password or login email.
        if (! RoleAccess::isSuperAdmin($actor)) {
            $attemptedRawPassword = filled($this->data['password'] ?? null);
            $attemptedEmailChange = isset($this->data['email']) && $this->data['email'] !== $record->email;

            if ($attemptedRawPassword || $attemptedEmailChange) {
                abort(403, 'Only Super Admin can change a user\'s password or login email.');
            }
        }

        // Validate submitted roles against Chain of Responsibility BEFORE saveRelationships() runs.
        $roleIds = array_filter((array) ($this->data['roles'] ?? []));
        $roleNames = Role::query()->whereIn('id', $roleIds)->pluck('name')->all();

        if (! RoleAccess::canAssignRoles($actor, $roleNames)) {
            abort(403, 'You can only assign roles strictly lower than your own rank.');
        }

        // Self-lockout protection for Super Admin editing their own account.
        if ($actor->is($record) && ! in_array('Super Admin', $roleNames, true)) {
            abort(403, 'You cannot remove the Super Admin role from your own account.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $actor = auth()->user();
        /** @var User $record */
        $record = $this->getRecord();

        // Defense-in-depth: strip credential fields for any non-Super-Admin actor.
        if (! RoleAccess::isSuperAdmin($actor)) {
            if (
                (array_key_exists('password', $data) && filled($data['password']))
                || (array_key_exists('email', $data) && $data['email'] !== $record->email)
            ) {
                abort(403, 'Only Super Admin can change a user\'s password or login email.');
            }

            unset($data['password'], $data['email']);
        }

        // Prevent Super Admin from deactivating their own account.
        if ($actor instanceof User && $actor->is($record)) {
            $data['is_active'] = true;
        }

        $this->passwordWasUpdated = array_key_exists('password', $data) && filled($data['password']);

        return $data;
    }

    protected function afterSave(): void
    {
        $actor = auth()->user();
        /** @var User $record */
        $record = $this->getRecord();
        $record->refresh();

        if (! $actor instanceof User) {
            return;
        }

        if ($this->passwordWasUpdated) {
            activity('auth')
                ->causedBy($actor)
                ->performedOn($record)
                ->event('admin_password_changed')
                ->withProperties([
                    'target_email' => $record->email,
                    'ip' => request()?->ip(),
                ])
                ->log("Super Admin directly updated password for {$record->email}");
        }

        if ($this->originalEmail !== null && $this->originalEmail !== $record->email) {
            activity('auth')
                ->causedBy($actor)
                ->performedOn($record)
                ->event('admin_email_changed')
                ->withProperties([
                    'old_email' => $this->originalEmail,
                    'new_email' => $record->email,
                    'ip' => request()?->ip(),
                ])
                ->log("Super Admin updated login email from {$this->originalEmail} to {$record->email}");
        }

        $newRoles = $record->getRoleNames()->values()->all();
        sort($this->originalRoles);
        sort($newRoles);

        if ($this->originalRoles !== $newRoles) {
            activity('auth')
                ->causedBy($actor)
                ->performedOn($record)
                ->event('user_roles_updated')
                ->withProperties([
                    'old_roles' => $this->originalRoles,
                    'new_roles' => $newRoles,
                    'ip' => request()?->ip(),
                ])
                ->log("Updated roles for {$record->email}");
        }
    }
}
