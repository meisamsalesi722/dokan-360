<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_redirects_to_the_storefront_login_form()
    {
        $response = $this->get('/login');

        $response->assertRedirect(route('auth.customer.login-register-form'));
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_login_register_flow_does_not_require_recaptcha()
    {
        Mail::fake();

        $this->get(route('auth.customer.login-register-form'))
            ->assertOk()
            ->assertDontSee('recaptcha', false);

        $response = $this->post(route('auth.customer.login-register'), [
            'id' => 'otpflow@example.test',
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString('/login-confirm/', $response->headers->get('Location'));
        $this->assertDatabaseHas('users', ['email' => 'otpflow@example.test']);
        $this->assertDatabaseCount('otps', 1);

        $this->get($response->headers->get('Location'))
            ->assertOk()
            ->assertDontSee('recaptcha', false);
    }

    public function test_users_can_not_authenticate_with_invalid_password()
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }
}
