<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use CreatesProducts;

    public function test_authenticated_user_can_comment_on_a_product()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->post(route('customer.market.addCcomment', $product->slug), ['body' => 'Great product'])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'body' => 'Great product',
            'author_id' => $user->id,
            'commentable_id' => $product->id,
            'commentable_type' => \App\Models\Market\Product::class,
            'seen' => 0,
        ]);
    }

    public function test_guest_is_redirected_before_commenting()
    {
        $product = $this->createProduct();

        $this->post(route('customer.market.addCcomment', $product->slug), ['body' => 'Great product'])
            ->assertRedirect(route('auth.customer.login-register-form'));
    }

    public function test_comment_body_is_required()
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->post(route('customer.market.addCcomment', $product->slug), ['body' => ''])
            ->assertSessionHasErrors('body');
    }
}
