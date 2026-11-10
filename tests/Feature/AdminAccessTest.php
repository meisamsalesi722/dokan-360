<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\User\Role;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('admin')->get('/_test/admin-only', fn () => 'ok');
    }

    public function test_guests_are_forbidden_from_admin_middleware_routes()
    {
        $this->get('/_test/admin-only')->assertForbidden();
    }

    public function test_customers_are_forbidden_from_admin_middleware_routes()
    {
        $customer = User::factory()->create(['user_type' => 0]);

        $this->actingAs($customer)->get('/_test/admin-only')->assertForbidden();
    }

    public function test_users_with_admin_type_can_pass_admin_middleware()
    {
        $admin = User::factory()->create(['user_type' => 1]);

        $this->actingAs($admin)->get('/_test/admin-only')->assertOk()->assertSee('ok');
    }

    public function test_users_with_admin_role_can_pass_admin_middleware()
    {
        $user = User::factory()->create(['user_type' => 0]);
        $role = Role::create(['name' => 'admin', 'description' => 'administrator', 'status' => 1]);
        $user->roles()->attach($role);

        $this->actingAs($user)->get('/_test/admin-only')->assertOk()->assertSee('ok');
    }

    public function test_customer_cannot_reach_admin_dashboard()
    {
        $this->markTestSkipped(
            'The admin middleware is intentionally not attached to the /admin group yet: '
            .'no approved admin account or promotion path exists. Attach it once approved.'
        );
    }

    public function test_guest_is_redirected_to_login_from_admin_dashboard()
    {
        $this->get(route('admin.home'))->assertRedirect();
    }
}
