<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use CreatesProducts;

    public function test_authenticated_user_can_toggle_a_favorite_product()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();
        $url = route('customer.market.product.add-to-favorite', $product->slug);

        $this->actingAs($user)->post($url)->assertOk()->assertJson(['status' => 1]);
        $this->assertDatabaseHas('product_user', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $this->actingAs($user)->post($url)->assertOk()->assertJson(['status' => 2]);
        $this->assertDatabaseMissing('product_user', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_guest_receives_login_required_status()
    {
        $product = $this->createProduct();

        $this->post(route('customer.market.product.add-to-favorite', $product->slug))
            ->assertOk()
            ->assertJson(['status' => 3]);
    }

    public function test_user_can_delete_a_favorite_from_their_profile()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();
        $user->products()->attach($product->id);

        $this->actingAs($user)
            ->delete(route('customer.profile.my-favorites.delete', $product))
            ->assertRedirect(route('customer.profile.my-favorites'));

        $this->assertDatabaseMissing('product_user', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }
}
