<?php

namespace App\Http\Controllers;

use App\Models\Content\Page;
use App\Models\Market\Product;
use App\Models\Market\ProductCategory;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = collect([
            ['loc' => route('customer.home'), 'lastmod' => now()],
            ['loc' => route('customer.products'), 'lastmod' => now()],
        ]);

        ProductCategory::where('status', 1)
            ->select('slug', 'updated_at')
            ->chunk(200, function ($categories) use ($urls) {
                foreach ($categories as $category) {
                    $urls->push([
                        'loc' => route('customer.products', ['category' => $category->slug]),
                        'lastmod' => $category->updated_at ?? now(),
                    ]);
                }
            });

        Product::where('status', 1)
            ->select('slug', 'updated_at')
            ->chunk(200, function ($products) use ($urls) {
                foreach ($products as $product) {
                    $urls->push([
                        'loc' => route('customer.market.product', $product->slug),
                        'lastmod' => $product->updated_at ?? now(),
                    ]);
                }
            });

        Page::select('slug', 'updated_at')
            ->chunk(200, function ($pages) use ($urls) {
                foreach ($pages as $page) {
                    $urls->push([
                        'loc' => route('customer.page', $page->slug),
                        'lastmod' => $page->updated_at ?? now(),
                    ]);
                }
            });

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
