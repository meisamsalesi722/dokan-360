<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class CompareTest extends TestCase
{
    use CreatesProducts;

    public function test_authenticated_user_can_toggle_a_product_in_compare_list()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();
        $url = route('customer.market.product.add-to-compare', $product->slug);

        $this->actingAs($user)->post($url)->assertOk()->assertJson(['status' => 1]);
        $this->assertDatabaseHas('compare_product', ['product_id' => $product->id]);

        $this->actingAs($user)->post($url)->assertOk()->assertJson(['status' => 2]);
        $this->assertDatabaseMissing('compare_product', ['product_id' => $product->id]);
    }

    public function test_guest_is_told_to_login_before_comparing()
    {
        $product = $this->createProduct();

        $this->post(route('customer.market.product.add-to-compare', $product->slug))
            ->assertOk()
            ->assertJson(['status' => 3]);
    }

    public function test_user_cannot_remove_another_users_compare_item()
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $product = $this->createProduct();
        $owner->compare()->create([])->products()->attach($product);

        $this->actingAs($other)
            ->delete(route('customer.market.product.remove-compare', $product->slug))
            ->assertRedirect();

        $this->assertDatabaseHas('compare_product', ['product_id' => $product->id]);
    }
}
