<?php

namespace Tests\Feature;

use App\Models\Market\CartItem;
use App\Models\User;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class CartTest extends TestCase
{
    use CreatesProducts;

    public function test_guests_are_redirected_from_the_cart()
    {
        $this->get(route('customer.sales-process.cart'))
            ->assertRedirect(route('auth.customer.login-register-form'));
    }

    public function test_authenticated_user_can_add_a_product_to_the_cart()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->post(route('customer.sales-process.add-to-cart', $product->slug), ['number' => 2])
            ->assertRedirect();

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'number' => 2,
        ]);
    }

    public function test_cart_quantity_above_the_limit_is_rejected()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->post(route('customer.sales-process.add-to-cart', $product->slug), ['number' => 10])
            ->assertSessionHasErrors('number');

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_cart_quantity_cannot_be_updated_above_the_limit()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();
        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'number' => 1,
        ]);

        $this->actingAs($user)
            ->post(route('customer.sales-process.update-cart'), ['number' => [$cartItem->id => 10]])
            ->assertSessionHasErrors('number.'.$cartItem->id);

        $this->assertDatabaseHas('cart_items', ['id' => $cartItem->id, 'number' => 1]);
    }

    public function test_user_can_update_cart_quantity_within_the_limit()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();
        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'number' => 1,
        ]);

        $this->actingAs($user)
            ->post(route('customer.sales-process.update-cart'), ['number' => [$cartItem->id => 3]])
            ->assertRedirect();

        $this->assertDatabaseHas('cart_items', ['id' => $cartItem->id, 'number' => 3]);
    }

    public function test_user_can_remove_their_own_cart_item()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();
        $cartItem = CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'number' => 1,
        ]);

        $this->actingAs($user)
            ->delete(route('customer.sales-process.remove-from-cart', $cartItem))
            ->assertRedirect();

        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
    }

    public function test_user_cannot_remove_another_users_cart_item()
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = $this->createProduct();
        $cartItem = CartItem::create([
            'user_id' => $owner->id,
            'product_id' => $product->id,
            'number' => 1,
        ]);

        $this->actingAs($otherUser)
            ->delete(route('customer.sales-process.remove-from-cart', $cartItem))
            ->assertForbidden();

        $this->assertDatabaseHas('cart_items', ['id' => $cartItem->id]);
    }
}
