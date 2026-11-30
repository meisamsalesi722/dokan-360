<?php

namespace App\Providers;

use App\Models\Notification;
use App\Models\Content\Comment;
use App\Models\Market\CartItem;
use App\Models\Market\ProductCategory;
use App\Models\Setting\Setting;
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
        $resolveSiteSetting = function () {
            static $setting;
            if ($setting === null) {
                $setting = Setting::first();
            }
            return $setting;
        };

        view()->composer('admin.layouts.header', function ($view) {
            $view->with('unseenComments', Comment::where('seen', 0)->get());
            $view->with('notifications', Notification::where('read_at', null)->get());
        });

        
            view()->composer('customer.layouts.header', function ($view) {
                $view->with(
                    'headerCategories',
                    \App\Models\Market\ProductCategory::whereNull('parent_id')
                        ->where('status', 1)
                        ->with(['children' => function ($query) {
                            $query->where('status', 1)->with(['children' => function ($query) {
                                $query->where('status', 1);
                            }]);
                        }])
                        ->get()
                );
                if(Auth::check()){
                    $cartItems = CartItem::with(['product', 'color', 'guarantee'])->where('user_id', auth()->id())->get();
                    $view->with('cartItems', $cartItems);
                }
            });

            view()->composer('customer.layouts.footer', function ($view) {
                $view->with(
                    'footerCategories',
                    ProductCategory::whereNull('parent_id')->where('status', 1)->orderBy('id')->take(5)->get()
                );
            });

            view()->composer(['customer.layouts.header', 'customer.layouts.head-tag', 'customer.auth.login-register', 'customer.auth.login-confirm', 'emails.layouts.header'], function ($view) use ($resolveSiteSetting) {
                $setting = $resolveSiteSetting();
                $logo = !empty($setting->logo) ? $setting->logo : 'customer-assets/images/logo/dokan360-logo.png';
                $view->with('siteLogo', asset($logo));
                $view->with('siteSetting', $setting);
            });

            Paginator::useBootstrap();

        
    }
}
