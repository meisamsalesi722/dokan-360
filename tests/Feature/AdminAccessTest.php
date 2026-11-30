<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\User\Role;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('admin')->get('/_test/admin-only', fn () => 'ok');
    }

    public function test_guests_are_redirected_from_admin_middleware_routes()
    {
        $this->get('/_test/admin-only')
            ->assertRedirect(route('auth.customer.login-register-form'));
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
        $customer = User::factory()->create(['user_type' => 0]);

        $this->actingAs($customer)->get(route('admin.home'))->assertForbidden();
    }

    public function test_admin_can_reach_admin_dashboard()
    {
        $admin = User::factory()->create(['user_type' => 1]);

        $this->actingAs($admin)->get(route('admin.home'))
            ->assertOk()
            ->assertSee('customer-assets/images/logo/dokan360-logo-light.png')
            ->assertSee('alt="Dokan360"', false)
            ->assertDontSee('admin-assets/images/logo.png');
    }

    public function test_guest_is_redirected_to_login_from_admin_dashboard()
    {
        $this->get(route('admin.home'))
            ->assertRedirect(route('auth.customer.login-register-form'));
    }

    public function test_customer_cannot_reach_internal_admin_routes()
    {
        $customer = User::factory()->create(['user_type' => 0]);

        $routes = [
            'admin.market.product.index',
            'admin.market.order.all',
            'admin.market.payment.online',
            'admin.content.category.index',
            'admin.content.post.index',
            'admin.user.customer.index',
            'admin.user.user-admin.index',
            'admin.notify.email.index',
            'admin.ticket.index',
            'admin.setting.index',
        ];

        foreach ($routes as $name) {
            $this->actingAs($customer)
                ->get(route($name))
                ->assertForbidden();
        }
    }

    public function test_admin_can_reach_previously_role_restricted_content_categories()
    {
        $admin = User::factory()->create(['user_type' => 1]);

        $this->actingAs($admin)
            ->get(route('admin.content.category.index'))
            ->assertOk();
    }

    public function test_every_admin_route_is_protected_by_admin_middleware()
    {
        $adminRoutes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($route) => Str::startsWith((string) $route->getName(), 'admin.'));

        $this->assertNotEmpty($adminRoutes);

        foreach ($adminRoutes as $route) {
            $this->assertContains(
                'admin',
                $route->gatherMiddleware(),
                "Route {$route->getName()} is missing the admin middleware."
            );
        }
    }
}
