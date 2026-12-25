<?php

namespace Tests\Feature\Filament;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\RequestPasswordReset;
use App\Filament\Resources\StaffProfileResource;
use App\Filament\Resources\StaffProfileResource\Pages\EditStaffProfile;
use App\Filament\Resources\UserResource;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\StaffProfile;
use App\Models\User;
use App\Notifications\AdminResetPasswordNotification;
use App\Support\RoleAccess;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ChainOfResponsibilityAndPasswordSecurityTest extends TestCase
{
    /** @var list<User> */
    private array $createdUsers = [];

    /** @var list<StaffProfile> */
    private array $createdProfiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdProfiles as $profile) {
            Activity::where('subject_type', StaffProfile::class)->where('subject_id', $profile->id)->delete();
            $profile->forceDelete();
        }

        foreach ($this->createdUsers as $user) {
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            Activity::where('subject_type', User::class)->where('subject_id', $user->id)->delete();
            Activity::where('causer_type', User::class)->where('causer_id', $user->id)->delete();
            $user->forceDelete();
        }

        parent::tearDown();
    }

    private function makeUser(string $name, array $roles, string $password = 'Secret@1234', bool $active = true): User
    {
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $user = User::create([
            'name' => $name,
            'email' => 'cor.' . strtolower(str_replace(' ', '.', $name)) . '.' . random_int(10000, 99999) . '@winwinsolutions.lk',
            'phone' => '077' . random_int(1000000, 9999999),
            'designation' => $roles[0] ?? 'Staff',
            'branch' => 'Head Office',
            'password' => Hash::make($password),
            'is_active' => $active,
        ]);

        if ($roles !== []) {
            $user->assignRole($roles);
        }

        $this->createdUsers[] = $user;

        return $user->fresh('roles');
    }

    private function makeProfile(string $name, ?User $linkedUser = null): StaffProfile
    {
        $profile = StaffProfile::create([
            'user_id' => $linkedUser?->id,
            'full_name' => $name,
            'nic_number' => '94' . str_pad((string) random_int(1, 365), 3, '0', STR_PAD_LEFT) . random_int(1000, 9999) . 'V',
            'phone_primary' => '077' . random_int(1000000, 9999999),
            'permanent_address' => 'Kegalle',
            'department' => 'Administration',
            'designation' => $linkedUser?->designation ?? 'Staff',
            'employment_type' => 'Permanent',
            'joined_date' => now()->toDateString(),
            'status' => 'Active',
            'basic_salary' => 75000,
        ]);

        $this->createdProfiles[] = $profile;

        return $profile->fresh('user');
    }

    public function test_dual_role_super_admin_has_rank_100_and_strict_chain_applies_across_all_ranks(): void
    {
        $superAdmin = $this->makeUser('Dual Super Admin', ['Director', 'Super Admin']);
        $directorA = $this->makeUser('Director A', ['Director']);
        $directorB = $this->makeUser('Director B', ['Director']);
        $inactiveDirector = $this->makeUser('Inactive Director', ['Director'], active: false);
        $branchManager = $this->makeUser('Branch Mgr', ['Branch Manager']);
        $accountsManager = $this->makeUser('Accounts Mgr', ['Manager Accounts']);
        $projectOfficer = $this->makeUser('Project Off', ['Project Officer']);
        $cashier = $this->makeUser('Cashier User', ['Cashier']);

        $this->assertSame(100, $superAdmin->roleRank());
        $this->assertTrue($superAdmin->isSuperAdmin());
        $this->assertSame(80, $directorA->roleRank());
        $this->assertSame(0, $inactiveDirector->roleRank());
        $this->assertSame(80, $inactiveDirector->effectiveRoleRank());

        // Super Admin > Director > Branch/Accounts Manager > Project Officer > Cashier
        $this->assertTrue(RoleAccess::canManageUser($superAdmin, $directorA));
        $this->assertTrue(RoleAccess::canManageUser($superAdmin, $inactiveDirector));
        $this->assertTrue(RoleAccess::canManageCredentials($superAdmin, $directorA));

        // Peer Directors cannot manage each other (even if peer is inactive) or Super Admin
        $this->assertFalse(RoleAccess::canManageUser($directorA, $directorB));
        $this->assertFalse(RoleAccess::canManageUser($directorA, $inactiveDirector));
        $this->assertFalse(RoleAccess::canManageUser($directorA, $superAdmin));

        // Director can manage lower ranks, NEVER credentials
        $this->assertTrue(RoleAccess::canManageUser($directorA, $branchManager));
        $this->assertTrue(RoleAccess::canManageUser($directorA, $projectOfficer));
        $this->assertFalse(RoleAccess::canManageCredentials($directorA, $branchManager));
        $this->assertFalse(RoleAccess::canManageCredentials($directorA, $cashier));

        // Peer managers (rank 60 vs 60) cannot manage each other; can manage rank 40 & 20
        $this->assertFalse(RoleAccess::canManageUser($branchManager, $accountsManager));
        $this->assertTrue(RoleAccess::canManageUser($branchManager, $projectOfficer));
        $this->assertTrue(RoleAccess::canManageUser($branchManager, $cashier));
        $this->assertFalse(RoleAccess::canManageUser($projectOfficer, $branchManager));
    }

    public function test_super_admin_can_change_director_password_email_and_send_sync_noreply_reset(): void
    {
        Notification::fake();

        $superAdmin = $this->makeUser('Oshen Super', ['Director', 'Super Admin']);
        $otherDirector = $this->makeUser('Nirash Director', ['Director'], 'OldDirPass@123');

        $this->actingAs($superAdmin);

        $directorRoleId = Role::where('name', 'Director')->value('id');
        $newEmail = 'nirash.updated.' . random_int(1000, 9999) . '@winwinsolutions.lk';

        Livewire::test(EditUser::class, ['record' => $otherDirector->getRouteKey()])
            ->assertSuccessful()
            ->fillForm([
                'name' => 'Nirash Updated',
                'email' => $newEmail,
                'password' => 'NewSuperSet@456',
                'roles' => [$directorRoleId],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $otherDirector->refresh();
        $this->assertSame('Nirash Updated', $otherDirector->name);
        $this->assertSame($newEmail, $otherDirector->email);
        $this->assertTrue(Hash::check('NewSuperSet@456', $otherDirector->password));

        // Super Admin triggers synchronous password reset email from noreply@winwinsolutions.lk
        Livewire::test(ListUsers::class)
            ->callTableAction('send_password_reset', $otherDirector);

        Notification::assertSentTo(
            $otherDirector,
            AdminResetPasswordNotification::class,
            function (AdminResetPasswordNotification $notification) use ($otherDirector): bool {
                $this->assertFalse($notification instanceof ShouldQueue);
                $this->assertTrue($notification->initiatedByAdmin);
                $mail = $notification->toMail($otherDirector);
                $this->assertSame('noreply@winwinsolutions.lk', $mail->from[0] ?? null);
                $this->assertStringContainsString('/admin/password-reset/reset', $notification->url);

                $html = (string) $mail->render();
                $this->assertStringContainsString('/images/brand/winwin-logo-pdf.png', $html);
                $this->assertStringContainsString('WIN WIN SOLUTIONS', $html);
                $this->assertStringContainsString('Reset My Password', $html);
                $this->assertStringContainsString('#E53935', $html);

                $notifHtml = view('emails.notification', [
                    'subjectLine' => 'Payment Received',
                    'recipientName' => 'Test Customer',
                    'bodyText' => 'Thank you for your payment.',
                ])->render();
                $this->assertStringContainsString('/images/brand/winwin-logo-pdf.png', $notifHtml);
                $this->assertStringContainsString('Payment Received', $notifHtml);

                return true;
            },
        );

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => $otherDirector->email,
        ]);

        $this->assertTrue(
            Activity::where('log_name', 'auth')
                ->where('event', 'admin_password_reset_sent')
                ->where('subject_id', $otherDirector->id)
                ->exists()
        );
    }

    public function test_super_admin_cannot_delete_deactivate_or_strip_own_super_admin_role(): void
    {
        $superAdmin = $this->makeUser('Solo Super', ['Director', 'Super Admin']);
        $directorRoleId = Role::where('name', 'Director')->value('id');

        $this->actingAs($superAdmin);

        $this->assertFalse($superAdmin->can('delete', $superAdmin));

        // Attempting to strip own Super Admin role aborts 403
        Livewire::test(EditUser::class, ['record' => $superAdmin->getRouteKey()])
            ->set('data.roles', [$directorRoleId])
            ->call('save')
            ->assertForbidden();

        $this->assertTrue($superAdmin->fresh()->hasRole('Super Admin'));
        $this->assertTrue($superAdmin->fresh()->is_active);
    }

    public function test_director_cannot_edit_peer_director_or_super_admin_and_cannot_change_junior_password_or_email(): void
    {
        Notification::fake();

        $superAdmin = $this->makeUser('Boss Super', ['Director', 'Super Admin']);
        $directorA = $this->makeUser('Director One', ['Director']);
        $directorB = $this->makeUser('Director Two', ['Director'], 'PeerPass@123');
        $junior = $this->makeUser('Junior Staff', ['Project Officer'], 'JuniorPass@123');
        $originalJuniorEmail = $junior->email;

        $this->actingAs($directorA);

        // Director gets 403 trying to edit peer Director, Super Admin, or own UserResource record
        $this->get(UserResource::getUrl('edit', ['record' => $directorB]))->assertForbidden();
        $this->get(UserResource::getUrl('edit', ['record' => $superAdmin]))->assertForbidden();
        $this->get(UserResource::getUrl('edit', ['record' => $directorA]))->assertForbidden();

        $this->assertFalse($directorA->can('delete', $directorB));
        $this->assertFalse($directorA->can('delete', $superAdmin));
        $this->assertFalse($directorA->can('manageCredentials', $junior));

        // Director CAN edit non-credential fields of a junior staff member
        $poRoleId = Role::where('name', 'Project Officer')->value('id');
        Livewire::test(EditUser::class, ['record' => $junior->getRouteKey()])
            ->assertSuccessful()
            ->assertFormFieldIsHidden('password')
            ->assertFormFieldIsDisabled('email')
            ->fillForm([
                'name' => 'Junior Renamed',
                'designation' => 'Senior Project Officer',
                'roles' => [$poRoleId],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $junior->refresh();
        $this->assertSame('Junior Renamed', $junior->name);
        $this->assertSame($originalJuniorEmail, $junior->email);
        $this->assertTrue(Hash::check('JuniorPass@123', $junior->password));

        // Tampered Livewire payload attempting to overwrite junior password MUST abort 403
        Livewire::test(EditUser::class, ['record' => $junior->getRouteKey()])
            ->set('data.password', 'Hijacked@999')
            ->call('save')
            ->assertForbidden();

        $this->assertTrue(Hash::check('JuniorPass@123', $junior->fresh()->password));

        // Tampered Livewire payload attempting to overwrite junior login email MUST abort 403
        Livewire::test(EditUser::class, ['record' => $junior->getRouteKey()])
            ->set('data.email', 'hijacked.junior@winwinsolutions.lk')
            ->call('save')
            ->assertForbidden();

        $this->assertSame($originalJuniorEmail, $junior->fresh()->email);

        // Tampered Livewire payload attempting to promote junior to Director on edit MUST abort 403 without mutating roles
        $directorRoleId = Role::where('name', 'Director')->value('id');
        Livewire::test(EditUser::class, ['record' => $junior->getRouteKey()])
            ->set('data.roles', [$directorRoleId])
            ->call('save')
            ->assertForbidden();

        $this->assertFalse($junior->fresh()->hasRole('Director'));
        $this->assertTrue($junior->fresh()->hasRole('Project Officer'));

        // Tampered Livewire payload attempting to assign Director role on create MUST abort 403
        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Rogue Director',
                'email' => 'rogue.dir.' . random_int(1000, 9999) . '@winwinsolutions.lk',
                'branch' => 'Head Office',
                'password' => 'TempPass@123',
            ])
            ->set('data.roles', [$directorRoleId])
            ->call('create')
            ->assertForbidden();

        // Director cannot invoke sendAdminPasswordReset even for a junior user
        $this->assertFalse(RoleAccess::canManageCredentials($directorA, $junior));
        Notification::assertNothingSent();
    }

    public function test_chain_of_responsibility_enforced_on_staff_profiles_and_erp_login_provisioning(): void
    {
        $directorA = $this->makeUser('Dir Staff A', ['Director']);
        $directorB = $this->makeUser('Dir Staff B', ['Director']);
        $branchManager = $this->makeUser('Branch Mgr A', ['Branch Manager']);
        $accountsManager = $this->makeUser('Accounts Mgr B', ['Manager Accounts']);
        $projectOfficer = $this->makeUser('Proj Off C', ['Project Officer']);

        $directorBProfile = $this->makeProfile('Director B Profile', $directorB);
        $accountsProfile = $this->makeProfile('Accounts Mgr Profile', $accountsManager);
        $officerProfile = $this->makeProfile('Officer Profile', $projectOfficer);
        $unlinkedStaff = $this->makeProfile('Unlinked Watcher', null);

        // Director A cannot edit Director B's StaffProfile, CAN edit Accounts Manager's
        $this->actingAs($directorA);
        $this->get(StaffProfileResource::getUrl('edit', ['record' => $directorBProfile]))->assertForbidden();
        $this->get(StaffProfileResource::getUrl('edit', ['record' => $accountsProfile]))->assertSuccessful();

        // Director A cannot provision a Director or Super Admin login via StaffProfileResource
        $this->expectException(AuthorizationException::class);
        try {
            StaffProfileResource::provisionErpLogin($unlinkedStaff, [
                'email' => 'escalated.' . random_int(1000, 9999) . '@winwinsolutions.lk',
                'password' => 'Escalate@123',
                'role' => 'Director',
            ]);
        } finally {
            $this->assertNull($unlinkedStaff->fresh()->user_id);
        }
    }

    public function test_branch_manager_cannot_edit_peer_or_director_staff_profile_but_can_edit_junior_profile(): void
    {
        $director = $this->makeUser('Dir Target', ['Director']);
        $branchManager = $this->makeUser('BM Actor', ['Branch Manager']);
        $accountsManager = $this->makeUser('AM Peer', ['Manager Accounts']);
        $projectOfficer = $this->makeUser('PO Junior', ['Project Officer']);

        $directorProfile = $this->makeProfile('Dir HR Profile', $director);
        $peerProfile = $this->makeProfile('AM HR Profile', $accountsManager);
        $juniorProfile = $this->makeProfile('PO HR Profile', $projectOfficer);

        $this->actingAs($branchManager);

        $this->get(StaffProfileResource::getUrl('edit', ['record' => $directorProfile]))->assertForbidden();
        $this->get(StaffProfileResource::getUrl('edit', ['record' => $peerProfile]))->assertForbidden();

        Livewire::test(EditStaffProfile::class, ['record' => $juniorProfile->getRouteKey()])
            ->assertSuccessful()
            ->fillForm([
                'phone_primary' => '0779998877',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('0779998877', $juniorProfile->fresh()->phone_primary);
    }

    public function test_any_active_user_can_change_own_password_only_with_valid_current_password_and_cannot_change_email(): void
    {
        $director = $this->makeUser('Self Change Director', ['Director'], 'CurrentPass@123');
        $originalEmail = $director->email;

        $this->actingAs($director);

        // Profile renders inside the full admin panel layout (not standalone simple password-reset card)
        $this->assertFalse(EditProfile::isSimple());
        $this->get('/admin/profile')->assertSuccessful()->assertSee('Account Details')->assertSee('Change Password');

        // Wrong current password fails validation and does NOT update password
        Livewire::test(EditProfile::class)
            ->assertSuccessful()
            ->assertFormFieldIsDisabled('email')
            ->fillForm([
                'name' => $director->name,
                'current_password' => 'WrongPass@999',
                'password' => 'BrandNewPass@456',
                'passwordConfirmation' => 'BrandNewPass@456',
            ])
            ->call('save')
            ->assertHasFormErrors(['current_password']);

        $this->assertTrue(Hash::check('CurrentPass@123', $director->fresh()->password));

        // Valid current password succeeds; phone updates, tampered email/designation are ignored
        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => 'Self Renamed Director',
                'phone' => '0771234567',
                'current_password' => 'CurrentPass@123',
                'password' => 'BrandNewPass@456',
                'passwordConfirmation' => 'BrandNewPass@456',
            ])
            ->set('data.email', 'tampered.self@winwinsolutions.lk')
            ->set('data.designation', 'Super Admin')
            ->call('save')
            ->assertHasNoFormErrors();

        $director->refresh();
        $this->assertSame('Self Renamed Director', $director->name);
        $this->assertSame('0771234567', $director->phone);
        $this->assertSame($originalEmail, $director->email);
        $this->assertSame('Director', $director->designation);
        $this->assertTrue(Hash::check('BrandNewPass@456', $director->password));

        $this->assertTrue(
            Activity::where('log_name', 'auth')
                ->where('event', 'own_password_changed')
                ->where('subject_id', $director->id)
                ->exists()
        );
    }

    public function test_self_service_forgot_password_sends_synchronously_from_noreply_and_resets_password(): void
    {
        Notification::fake();

        $cashier = $this->makeUser('Forgot Cashier', ['Cashier'], 'InitialPass@123');

        Livewire::test(RequestPasswordReset::class)
            ->fillForm([
                'email' => $cashier->email,
            ])
            ->call('request')
            ->assertHasNoFormErrors();

        $capturedToken = null;

        Notification::assertSentTo(
            $cashier,
            AdminResetPasswordNotification::class,
            function (AdminResetPasswordNotification $notification) use ($cashier, &$capturedToken): bool {
                $this->assertFalse($notification instanceof ShouldQueue);
                $this->assertFalse($notification->initiatedByAdmin);
                $mail = $notification->toMail($cashier);
                $this->assertSame('noreply@winwinsolutions.lk', $mail->from[0] ?? null);
                $capturedToken = $notification->token;

                return true;
            },
        );

        $this->assertNotNull($capturedToken);

        // Verify the issued token actually resets the user's password cleanly via the password broker
        $status = Password::broker()->reset(
            [
                'email' => $cashier->email,
                'token' => $capturedToken,
                'password' => 'ResetSuccess@789',
                'password_confirmation' => 'ResetSuccess@789',
            ],
            function (User $user, string $password): void {
                $user->forceFill(['password' => Hash::make($password)])->save();
            }
        );

        $this->assertSame(Password::PASSWORD_RESET, $status);
        $this->assertTrue(Hash::check('ResetSuccess@789', $cashier->fresh()->password));
    }
}
