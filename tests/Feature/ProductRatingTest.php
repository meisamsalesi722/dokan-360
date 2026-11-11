<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class ProductRatingTest extends TestCase
{
    use CreatesProducts;

    public function test_rating_outside_the_allowed_range_is_rejected()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->post(route('customer.market.addRate', $product->slug), ['rating' => 9])
            ->assertSessionHasErrors('rating');
    }

    public function test_rating_must_be_present()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->post(route('customer.market.addRate', $product->slug), [])
            ->assertSessionHasErrors('rating');
    }
}
