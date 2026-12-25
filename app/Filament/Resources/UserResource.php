<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use App\Notifications\AdminResetPasswordNotification;
use App\Support\RoleAccess;
use App\Support\SriLankanPhone;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Users & Roles';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('User Account & Operational Role')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->placeholder('e.g., Oshen Sathsara'),
                        Forms\Components\TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->disabled(fn (string $operation): bool => $operation === 'edit' && ! RoleAccess::isSuperAdmin(auth()->user()))
                            ->dehydrated(fn (string $operation): bool => $operation === 'create' || RoleAccess::isSuperAdmin(auth()->user()))
                            ->helperText(fn (string $operation): ?string => ($operation === 'edit' && ! RoleAccess::isSuperAdmin(auth()->user()))
                                ? 'Only Super Admin can change an existing user\'s login email.'
                                : null),
                        Forms\Components\TextInput::make('phone')
                            ->label('Phone Number')
                            ->tel()
                            ->placeholder('07X XXXXXXX'),
                        Forms\Components\TextInput::make('designation')
                            ->label('Company Designation')
                            ->placeholder('e.g., Managing Director, Branch Manager, Technical Officer'),
                        Forms\Components\Select::make('branch')
                            ->label('Assigned Branch')
                            ->options([
                                'Head Office' => 'Head Office / Colombo',
                                'Kandy' => 'Kandy Branch',
                                'Kegalle' => 'Kegalle Branch',
                                'Kurunegala' => 'Kurunegala Branch',
                            ])
                            ->default('Head Office')
                            ->required(),
                        Forms\Components\Select::make('roles')
                            ->label('Assigned Roles & Permissions')
                            ->relationship(
                                name: 'roles',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->whereIn(
                                    'name',
                                    RoleAccess::assignableRolesFor(auth()->user()),
                                ),
                            )
                            ->multiple()
                            ->preload()
                            ->required()
                            ->helperText(fn (): ?string => RoleAccess::isSuperAdmin(auth()->user())
                                ? null
                                : 'You can only assign roles strictly lower than your own rank.'),
                        Forms\Components\TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn (?string $state, string $operation): bool => filled($state)
                                && ($operation === 'create' || RoleAccess::isSuperAdmin(auth()->user())))
                            ->visible(fn (string $operation): bool => $operation === 'create' || RoleAccess::isSuperAdmin(auth()->user()))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->helperText(fn (string $operation): ?string => $operation === 'edit'
                                ? 'Leave blank to keep existing password. Only Super Admin can directly change another user\'s password.'
                                : 'Initial password for the new account.'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Account Active')
                            ->default(true)
                            ->disabled(fn (?User $record): bool => $record !== null && $record->is(auth()->user()))
                            ->helperText(fn (?User $record): ?string => ($record !== null && $record->is(auth()->user()))
                                ? 'You cannot deactivate your own active account.'
                                : null),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—')
                    ->description(fn (User $record) => SriLankanPhone::quickActionLinksHtml($record->phone))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('designation')
                    ->label('Designation')
                    ->sortable(),
                Tables\Columns\TextColumn::make('branch')
                    ->label('Branch')
                    ->sortable(),
                Tables\Columns\TagsColumn::make('roles.name')
                    ->label('Roles'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('branch')
                    ->options([
                        'Head Office' => 'Head Office',
                        'Kandy' => 'Kandy Branch',
                        'Kegalle' => 'Kegalle Branch',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Users'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('send_password_reset')
                    ->label('Send Password Reset')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->visible(fn (User $record): bool => RoleAccess::canManageCredentials(auth()->user(), $record) && $record->is_active)
                    ->authorize(fn (User $record): bool => RoleAccess::canManageCredentials(auth()->user(), $record))
                    ->requiresConfirmation()
                    ->modalHeading('Send Password Reset Email')
                    ->modalDescription(fn (User $record): string => "Send a password reset link from noreply@winwinsolutions.lk to {$record->email}?")
                    ->action(function (User $record): void {
                        static::sendAdminPasswordReset($record);
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn (): bool => RoleAccess::isSuperAdmin(auth()->user()))
                        ->action(function (Collection $records): void {
                            $actor = auth()->user();
                            $deleted = 0;

                            foreach ($records as $record) {
                                if ($record instanceof User && RoleAccess::canDeleteUser($actor, $record)) {
                                    $record->delete();
                                    $deleted++;
                                }
                            }

                            Notification::make()
                                ->title($deleted > 0 ? "Deleted {$deleted} user(s)" : 'No eligible users deleted')
                                ->success()
                                ->send();
                        }),
                ]),
            ]);
    }

    /**
     * Super-Admin-only synchronous password reset dispatch from noreply@winwinsolutions.lk.
     */
    public static function sendAdminPasswordReset(User $target): void
    {
        $actor = auth()->user();

        if (! RoleAccess::canManageCredentials($actor, $target)) {
            abort(403, 'Only Super Admin can trigger a password reset for a lower-ranked account.');
        }

        if (! $target->is_active) {
            Notification::make()
                ->title('Cannot reset password for an inactive user')
                ->danger()
                ->send();

            return;
        }

        $broker = Password::broker(Filament::getAuthPasswordBroker());
        $token = $broker->createToken($target);
        $panel = Filament::getPanel('admin');
        $url = $panel
            ? $panel->getResetPasswordUrl($token, $target)
            : url('/admin/password-reset/reset?token=' . urlencode($token) . '&email=' . urlencode($target->email));

        try {
            $target->notifyNow(new AdminResetPasswordNotification(
                token: $token,
                url: $url,
                initiatedByAdmin: true,
            ));
        } catch (\Throwable $e) {
            Log::error('Admin password reset email failed', [
                'actor_id' => $actor?->id,
                'target_id' => $target->id,
                'target_email' => $target->email,
                'error' => $e->getMessage(),
            ]);

            Notification::make()
                ->title('Could not send password reset email')
                ->body('Mail server rejected or failed the connection. Check MAIL_* settings in .env and laravel.log.')
                ->danger()
                ->persistent()
                ->send();

            return;
        }

        activity('auth')
            ->causedBy($actor)
            ->performedOn($target)
            ->event('admin_password_reset_sent')
            ->withProperties([
                'target_email' => $target->email,
                'from' => (string) config('mail.noreply.address', 'noreply@winwinsolutions.lk'),
                'ip' => request()?->ip(),
            ])
            ->log("Super Admin sent password reset email to {$target->email}");

        Notification::make()
            ->title("Password reset link sent to {$target->email}")
            ->success()
            ->send();
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
