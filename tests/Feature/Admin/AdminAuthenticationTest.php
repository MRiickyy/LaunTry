<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ensure the admin login screen renders successfully for guests.
     */
    public function test_admin_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $response->assertSee('Masuk ke Panel Admin');
    }

    /**
     * Ensure an active admin can authenticate and reach the dashboard.
     */
    public function test_active_admin_can_authenticate(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Ensure authentication fails when password is invalid.
     */
    public function test_admin_cannot_authenticate_with_invalid_password(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
    }

    /**
     * Ensure required login fields are validated.
     */
    public function test_login_requires_valid_email_and_password(): void
    {
        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => 'not-an-email',
            'password' => '',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors(['email', 'password']);
    }

    /**
     * Ensure non-admin users are rejected at login.
     */
    public function test_non_admin_user_cannot_login_to_admin_panel(): void
    {
        $staff = User::factory()->create([
            'role' => UserRole::Staff,
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $staff->email,
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
    }

    /**
     * Ensure inactive admin accounts cannot authenticate.
     */
    public function test_inactive_admin_cannot_login(): void
    {
        $admin = User::factory()->admin()->inactive()->create([
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
    }

    /**
     * Ensure too many failed login attempts trigger rate limiting.
     */
    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('secret123'),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.store'), [
                'email' => $admin->email,
                'password' => 'wrong-password',
            ]);
        }

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'secret123',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
    }

    /**
     * Ensure guests are redirected from dashboard to login.
     */
    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Ensure authenticated non-admin users cannot access dashboard directly.
     */
    public function test_authenticated_non_admin_is_logged_out_from_dashboard(): void
    {
        $staff = User::factory()->create([
            'role' => UserRole::Staff,
        ]);

        $response = $this->actingAs($staff)->get(route('admin.dashboard'));

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
    }

    /**
     * Ensure authenticated admin can view dashboard and is redirected away from login.
     */
    public function test_authenticated_admin_can_view_dashboard_and_cannot_visit_login(): void
    {
        $admin = User::factory()->admin()->create();

        $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee($admin->name);

        $loginResponse = $this->actingAs($admin)->get(route('admin.login'));
        $loginResponse->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Ensure an authenticated admin can log out cleanly.
     */
    public function test_admin_can_logout(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.logout'));

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHas('status');
    }

    /**
     * Ensure the admin seeder creates an active admin account idempotently.
     */
    public function test_admin_seeder_creates_default_admin_idempotently(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@launtry.test',
            'role' => UserRole::Admin->value,
            'is_active' => true,
        ]);
    }

    /**
     * Ensure the admin seeder does not create a known-password account in production.
     */
    public function test_admin_seeder_is_skipped_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->artisan('db:seed', [
            '--class' => AdminSeeder::class,
            '--force' => true,
        ])->assertSuccessful();

        $this->assertDatabaseCount('users', 0);
    }
}
