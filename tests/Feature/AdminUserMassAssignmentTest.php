<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminUserMassAssignmentTest extends TestCase
{
    public function test_user_type_cannot_be_injected_when_updating_an_admin()
    {
        $actor = User::factory()->create(['user_type' => 1]);
        $target = User::factory()->create(['user_type' => 0]);

        $this->actingAs($actor)
            ->put(route('admin.user.user-admin.update', $target), [
                'first_name' => 'Test',
                'last_name' => 'User',
                'user_type' => 1,
            ])
            ->assertRedirect(route('admin.user.user-admin.index'));

        $this->assertDatabaseHas('users', ['id' => $target->id, 'user_type' => 0]);
    }

    public function test_user_type_cannot_be_injected_when_updating_a_customer()
    {
        $actor = User::factory()->create(['user_type' => 1]);
        $target = User::factory()->create(['user_type' => 0]);

        $this->actingAs($actor)
            ->put(route('admin.user.customer.update', $target), [
                'first_name' => 'Test',
                'last_name' => 'User',
                'user_type' => 1,
            ])
            ->assertRedirect(route('admin.user.customer.index'));

        $this->assertDatabaseHas('users', ['id' => $target->id, 'user_type' => 0]);
    }

    public function test_customers_cannot_submit_admin_user_updates()
    {
        $customer = User::factory()->create(['user_type' => 0]);
        $target = User::factory()->create(['user_type' => 0]);

        $this->actingAs($customer)
            ->put(route('admin.user.user-admin.update', $target), [
                'first_name' => 'Test',
                'last_name' => 'User',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $target->id, 'user_type' => 0]);
    }

    public function test_admin_can_still_update_names()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $target = User::factory()->create(['user_type' => 1]);

        $this->actingAs($admin)
            ->put(route('admin.user.user-admin.update', $target), [
                'first_name' => 'Ali',
                'last_name' => 'Ahmadi',
            ])
            ->assertRedirect(route('admin.user.user-admin.index'));

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'first_name' => 'Ali',
            'last_name' => 'Ahmadi',
        ]);
    }

    public function test_password_cannot_be_overwritten_through_the_profile_update()
    {
        $admin = User::factory()->create(['user_type' => 1]);
        $target = User::factory()->create(['user_type' => 1]);
        $originalPassword = $target->password;

        $this->actingAs($admin)
            ->put(route('admin.user.user-admin.update', $target), [
                'first_name' => 'Test',
                'last_name' => 'User',
                'password' => 'Injected123!',
                'password_confirmation' => 'Injected123!',
            ])
            ->assertRedirect(route('admin.user.user-admin.index'));

        $this->assertSame($originalPassword, $target->fresh()->password);
    }
}
