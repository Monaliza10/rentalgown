<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = RentalOrder::query()
            ->with(['user', 'items.gown'])
            ->latest('order_id')
            ->paginate(10);

        return view('admin.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function approve(RentalOrder $order): RedirectResponse
    {
        $order->update(['status' => 'approved']);

        return redirect()->route('admin.orders.index')->with('success', 'Order approved.');
    }

    public function reject(RentalOrder $order): RedirectResponse
    {
        $order->update(['status' => 'rejected']);

        return redirect()->route('admin.orders.index')->with('success', 'Order rejected.');
    }
}
