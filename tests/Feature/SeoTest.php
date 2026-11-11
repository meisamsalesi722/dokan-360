<?php

namespace Tests\Feature;

use Tests\Concerns\CreatesProducts;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use CreatesProducts;

    public function test_category_url_uses_slug_and_lists_products()
    {
        $product = $this->createProduct();

        $this->get(route('customer.products', ['category' => 'test-category']))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_sitemap_lists_products_and_categories()
    {
        $product = $this->createProduct();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('customer.market.product', $product->slug), false)
            ->assertSee(route('customer.products', ['category' => 'test-category']), false);
    }

    public function test_product_page_exposes_structured_data_with_real_price()
    {
        $product = $this->createProduct([
            'name' => 'Samsung Galaxy A55',
            'slug' => 'samsung-galaxy-a55',
        ]);

        $this->get(route('customer.market.product', $product->slug))
            ->assertOk()
            ->assertSee('application/ld+json', false)
            ->assertSee('"price": ' . ($product->price * 10), false);
    }
}
