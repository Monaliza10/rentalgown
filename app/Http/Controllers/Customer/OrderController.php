<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\RentalOrder;
use App\Support\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = RentalOrder::query()
            ->where('user_id', auth()->id())
            ->with(['items.gown', 'payments'])
            ->latest('order_id')
            ->paginate(10);

        return view('customer.orders.index', [
            'orders' => $orders,
            'cartCount' => CartService::count(),
        ]);
    }
}
