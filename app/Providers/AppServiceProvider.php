<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\GownDetail;
use App\Models\PaymentDetail;
use App\Models\RentalOrder;
use App\Models\ReturnDetail;
use App\Models\SupplierDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Route model bindings for custom primary keys
        Route::model('gown', GownDetail::class);
        Route::model('category', Category::class);
        Route::model('supplier', SupplierDetail::class);
        Route::model('order', RentalOrder::class);
        Route::model('payment', PaymentDetail::class);
        Route::model('return', ReturnDetail::class);

        View::composer('*', function ($view) {
            $pendingOrders = 0;
            $pendingPayments = 0;

            if (Auth::check() && Auth::user()->role === 'admin') {
                $pendingOrders = RentalOrder::where('status', 'pending')->count();
                $pendingPayments = PaymentDetail::whereIn('payment_status', ['pending', 'pending_confirmation'])->count();
            }

            $view->with('adminPendingOrders', $pendingOrders);
            $view->with('adminPendingPayments', $pendingPayments);
        });
    }
}
