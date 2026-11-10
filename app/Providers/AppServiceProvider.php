<?php

namespace App\Providers;

use App\Models\Notification;
use App\Models\Content\Comment;
use App\Models\Market\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        view()->composer('admin.layouts.header', function ($view) {
            $view->with('unseenComments', Comment::where('seen', 0)->get());
            $view->with('notifications', Notification::where('read_at', null)->get());
        });

        
            view()->composer('customer.layouts.header', function ($view) {
                if(Auth::check()){
                    $cartItems = CartItem::with(['product', 'color', 'guarantee'])->where('user_id', auth()->id())->get();
                    $view->with('cartItems', $cartItems);
                }
            });

            Paginator::useBootstrap();

        
    }
}
