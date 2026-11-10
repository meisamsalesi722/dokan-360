<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ProfileInformationTest extends TestCase
{
    public function test_profile_page_requires_authentication()
    {
        $this->get(route('customer.profile.profile'))
            ->assertRedirect(route('auth.customer.login-register-form'));
    }

    public function test_profile_page_can_be_rendered()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('customer.profile.profile'))
            ->assertOk();
    }

    public function test_profile_information_can_be_updated()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('customer.profile.profile.update'), [
            'first_name' => 'Mehrdad',
            'last_name' => 'Sadeghi',
            'national_code' => '0499370899',
        ]);

        $response->assertRedirect(route('customer.profile.profile'));
        $this->assertSame('Mehrdad', $user->fresh()->first_name);
        $this->assertSame('Sadeghi', $user->fresh()->last_name);
        $this->assertSame('0499370899', $user->fresh()->national_code);
    }

    public function test_profile_information_update_validates_national_code()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('customer.profile.profile.update'), [
            'first_name' => 'Mehrdad',
            'last_name' => 'Sadeghi',
            'national_code' => '1111111111',
        ]);

        $response->assertSessionHasErrors('national_code');
    }
}
