<?php

namespace Tests\Feature;

use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use CreatesProducts;

    public function test_home_page_renders()
    {
        $this->get(route('customer.home'))->assertOk();
    }

    public function test_product_list_can_be_searched()
    {
        $this->createProduct(['name' => 'Samsung Galaxy A55']);

        $this->get(route('customer.products', ['search' => 'Galaxy']))
            ->assertOk()
            ->assertSee('Samsung Galaxy A55');
    }

    public function test_product_list_can_be_filtered_by_price()
    {
        $this->createProduct(['name' => 'Cheap Phone', 'slug' => 'cheap-phone', 'price' => 100000]);
        $this->createProduct(['name' => 'Expensive Phone', 'slug' => 'expensive-phone', 'price' => 9000000]);

        $this->get(route('customer.products', ['min_price' => 1000000, 'max_price' => 10000000]))
            ->assertOk()
            ->assertSee('Expensive Phone')
            ->assertDontSee('Cheap Phone');
    }

    public function test_product_page_renders()
    {
        $this->createProduct([
            'name' => 'Samsung Galaxy A55',
            'slug' => 'samsung-galaxy-a55',
        ]);

        $this->get(route('customer.market.product', 'samsung-galaxy-a55'))
            ->assertOk()
            ->assertSee('Samsung Galaxy A55');
    }

    public function test_unknown_product_returns_not_found()
    {
        $this->get(route('customer.market.product', 'missing-product'))->assertNotFound();
    }
}
