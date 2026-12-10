<?php

namespace Tests\Feature;
use App\Models\Permission;
use App\Notifications\StaffActivationNotification;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class StaffActivationTest extends TestCase
{
    use RefreshDatabase;

    /**
 * Create an authorized Super Administrator for staff management tests.
 */
private function createSuperAdministrator(): User
{
    $role = Role::create([
        'name' => 'Super Administrator',
        'slug' => 'super-administrator',
        'description' => 'Test Super Administrator',
        'is_active' => true,
    ]);

    $permission = Permission::create([
        'name' => 'Update Users',
        'slug' => 'users.update',
        'module' => 'users',
        'description' => 'Permission to update staff accounts',
    ]);

    $role->permissions()->attach($permission->id);

    $admin = User::factory()->create([
        'is_active' => true,
        'approval_status' => 'approved',
    ]);

    $admin->roles()->attach($role->id);

    return $admin;
}
    /**
     * Create a staff account and assign a role.
     */
    private function createStaff(
        string $approvalStatus = 'approved',
        bool $active = false,
        bool $activeRole = true
    ): User {
        $role = Role::create([
            'name' => 'Test Staff ' . Str::random(6),
            'slug' => 'test-staff-' . Str::lower(Str::random(8)),
            'description' => 'Role used for activation tests',
            'is_active' => $activeRole,
        ]);

        $user = User::factory()->create([
            'is_active' => $active,
            'approval_status' => $approvalStatus,
        ]);

        $user->roles()->attach($role->id);

        return $user;
    }

    /**
     * Create a stored activation token.
     */
    private function createActivationToken(
        User $user,
        ?string $plainToken = null,
        ?\Illuminate\Support\Carbon $expiresAt = null
    ): string {
        $plainToken ??= Str::random(64);

        DB::table('staff_activation_tokens')->insert([
            'user_id' => $user->id,
            'token' => hash('sha256', $plainToken),
            'expires_at' => $expiresAt ?? now()->addHours(24),
            'created_at' => now(),
        ]);

        return $plainToken;
    }

    public function test_approved_staff_can_view_valid_activation_page(): void
    {
        $user = $this->createStaff();
        $token = $this->createActivationToken($user);

        $response = $this->get(route('staff.activation.show', [
            'user' => $user->id,
            'token' => $token,
        ]));

        $response->assertOk();
        $response->assertViewIs('auth.activate-staff');
    }

    public function test_approved_staff_can_activate_account_with_valid_token(): void
    {
        $user = $this->createStaff();
        $token = $this->createActivationToken($user);

        $response = $this->post(route('staff.activation.store'), [
            'user_id' => $user->id,
            'token' => $token,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('login'));

        $user->refresh();

        $this->assertTrue((bool) $user->is_active);
        $this->assertSame('approved', $user->approval_status);
        $this->assertTrue(Hash::check('NewSecurePassword123!', $user->password));
        $this->assertNotNull($user->email_verified_at);

        $this->assertDatabaseMissing('staff_activation_tokens', [
            'user_id' => $user->id,
        ]);
    }

    public function test_activation_token_cannot_be_used_twice(): void
    {
        $user = $this->createStaff();
        $token = $this->createActivationToken($user);

        $this->post(route('staff.activation.store'), [
            'user_id' => $user->id,
            'token' => $token,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ])->assertSessionHasNoErrors();

        $response = $this->post(route('staff.activation.store'), [
            'user_id' => $user->id,
            'token' => $token,
            'password' => 'AnotherSecurePassword123!',
            'password_confirmation' => 'AnotherSecurePassword123!',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_expired_activation_token_is_rejected(): void
    {
        $user = $this->createStaff();

        $token = $this->createActivationToken(
            $user,
            null,
            now()->subHour()
        );

        $response = $this->post(route('staff.activation.store'), [
            'user_id' => $user->id,
            'token' => $token,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ]);

        $response->assertSessionHasErrors('email');

        $user->refresh();

        $this->assertFalse((bool) $user->is_active);
    }

    public function test_pending_staff_cannot_activate_account(): void
    {
        $user = $this->createStaff('pending');
        $token = $this->createActivationToken($user);

        $response = $this->post(route('staff.activation.store'), [
            'user_id' => $user->id,
            'token' => $token,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ]);

        $response->assertSessionHasErrors('email');

        $user->refresh();

        $this->assertFalse((bool) $user->is_active);
    }

    public function test_rejected_staff_cannot_activate_account(): void
    {
        $user = $this->createStaff('rejected');
        $token = $this->createActivationToken($user);

        $response = $this->post(route('staff.activation.store'), [
            'user_id' => $user->id,
            'token' => $token,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ]);

        $response->assertSessionHasErrors('email');

        $user->refresh();

        $this->assertFalse((bool) $user->is_active);
    }

    public function test_staff_without_active_role_cannot_activate_account(): void
    {
        $user = $this->createStaff('approved', false, false);
        $token = $this->createActivationToken($user);

        $response = $this->post(route('staff.activation.store'), [
            'user_id' => $user->id,
            'token' => $token,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ]);

        $response->assertSessionHasErrors('email');

        $user->refresh();

        $this->assertFalse((bool) $user->is_active);
    }

    public function test_activation_requires_password_confirmation(): void
    {
        $user = $this->createStaff();
        $token = $this->createActivationToken($user);

        $response = $this->post(route('staff.activation.store'), [
            'user_id' => $user->id,
            'token' => $token,
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'DifferentPassword123!',
        ]);

        $response->assertSessionHasErrors('password');

        $user->refresh();

        $this->assertFalse((bool) $user->is_active);
    }

public function test_super_administrator_can_approve_staff_and_send_activation_invitation(): void
{
    Notification::fake();

    $admin = $this->createSuperAdministrator();
    $staff = $this->createStaff('pending', false, true);

    $response = $this->actingAs($admin)->patch(
        route('admin.staff.approve', $staff->id)
    );

    $response->assertRedirect(route('admin.staff.index'));

    $staff->refresh();

    $this->assertSame('approved', $staff->approval_status);
    $this->assertFalse((bool) $staff->is_active);
    $this->assertSame($admin->id, $staff->reviewed_by);
    $this->assertNotNull($staff->reviewed_at);

    Notification::assertSentTo(
        $staff,
        StaffActivationNotification::class
    );

    $this->assertDatabaseHas('staff_activation_tokens', [
        'user_id' => $staff->id,
    ]);
}

public function test_resending_invitation_replaces_previous_activation_token(): void
{
    Notification::fake();

    $admin = $this->createSuperAdministrator();
    $staff = $this->createStaff('approved', false, true);

    $this->createActivationToken($staff);

    $oldTokenHash = DB::table('staff_activation_tokens')
        ->where('user_id', $staff->id)
        ->value('token');

    $response = $this->actingAs($admin)->post(
        route('admin.staff.resend-invitation', $staff->id)
    );

    $response->assertRedirect(route('admin.staff.index'));

    $newTokenHash = DB::table('staff_activation_tokens')
        ->where('user_id', $staff->id)
        ->value('token');

    $this->assertNotNull($newTokenHash);
    $this->assertNotSame($oldTokenHash, $newTokenHash);

    Notification::assertSentTo(
        $staff,
        StaffActivationNotification::class
    );
}

public function test_staff_without_active_role_cannot_be_approved(): void
{
    Notification::fake();

    $admin = $this->createSuperAdministrator();
    $staff = $this->createStaff('pending', false, false);

    $response = $this->actingAs($admin)->patch(
        route('admin.staff.approve', $staff->id)
    );

    $response->assertStatus(422);

    $staff->refresh();

    $this->assertSame('pending', $staff->approval_status);
    $this->assertFalse((bool) $staff->is_active);

    Notification::assertNothingSent();
}

public function test_email_failure_does_not_reverse_staff_approval(): void
{
    $admin = $this->createSuperAdministrator();
    $staff = $this->createStaff('pending', false, true);

    \Illuminate\Support\Facades\Notification::shouldReceive('send')
        ->once()
        ->andThrow(new \RuntimeException('SMTP server unavailable'));

    $response = $this->actingAs($admin)->patch(
        route('admin.staff.approve', $staff->id)
    );

    $response
        ->assertRedirect(route('admin.staff.index'))
        ->assertSessionHas('warning');

    $staff->refresh();

    $this->assertSame('approved', $staff->approval_status);
    $this->assertFalse((bool) $staff->is_active);

    $this->assertDatabaseHas('staff_activation_tokens', [
        'user_id' => $staff->id,
    ]);
}


}
