<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCreateCommandTest extends TestCase
{
    public function test_existing_user_is_promoted_to_admin()
    {
        $user = User::factory()->create([
            'email' => 'promote@example.com',
            'user_type' => 0,
        ]);

        $this->artisan('admin:create', ['--email' => 'promote@example.com'])
            ->assertExitCode(0);

        $this->assertSame(1, (int) $user->fresh()->user_type);
    }

    public function test_promoting_twice_does_not_create_a_duplicate()
    {
        User::factory()->create(['email' => 'promote@example.com', 'user_type' => 0]);

        $this->artisan('admin:create', ['--email' => 'promote@example.com'])->assertExitCode(0);
        $this->artisan('admin:create', ['--email' => 'promote@example.com'])->assertExitCode(0);

        $this->assertSame(1, User::where('email', 'promote@example.com')->count());
    }

    public function test_promotion_preserves_existing_account_data()
    {
        $user = User::factory()->create([
            'email' => 'promote@example.com',
            'first_name' => 'Original',
            'last_name' => 'Person',
            'status' => 0,
            'user_type' => 0,
        ]);
        $password = $user->password;

        $this->artisan('admin:create', ['--email' => 'promote@example.com'])->assertExitCode(0);

        $user->refresh();
        $this->assertSame('Original', $user->first_name);
        $this->assertSame('Person', $user->last_name);
        $this->assertSame(0, (int) $user->status);
        $this->assertSame($password, $user->password);
    }

    public function test_missing_user_is_created_with_a_hashed_password()
    {
        $this->artisan('admin:create', ['--email' => 'new-admin@example.com'])
            ->expectsQuestion('Password', 'StrongPass1!')
            ->expectsQuestion('Confirm password', 'StrongPass1!')
            ->assertExitCode(0);

        $user = User::where('email', 'new-admin@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame(1, (int) $user->user_type);
        $this->assertNotSame('StrongPass1!', $user->password);
        $this->assertTrue(Hash::check('StrongPass1!', $user->password));
    }

    public function test_invalid_email_is_rejected()
    {
        $this->artisan('admin:create', ['--email' => 'not-an-email'])
            ->assertExitCode(1);

        $this->assertSame(0, User::where('email', 'not-an-email')->count());
    }

    public function test_promote_only_does_not_create_missing_users()
    {
        $this->artisan('admin:create', [
            '--email' => 'missing@example.com',
            '--promote-only' => true,
        ])->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'missing@example.com']);
    }
}
