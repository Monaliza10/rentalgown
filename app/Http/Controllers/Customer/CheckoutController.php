<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaymentDetail;
use App\Models\RentalItem;
use App\Models\RentalOrder;
use App\Support\CartService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View
    {
        $cartItems = CartService::get();
        $subtotalPerDay = CartService::subtotalPerDay();

        return view('customer.checkout.index', [
            'cartItems' => $cartItems,
            'subtotalPerDay' => $subtotalPerDay,
            'cartCount' => CartService::count(),
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rental_start_date' => ['required', 'date', 'after_or_equal:today'],
            'rental_end_date' => ['required', 'date', 'after_or_equal:rental_start_date'],
            'payment_type' => ['required', 'in:downpayment,full'],
            'payment_method' => ['required', 'in:Bank Transfer,Gcash,Cash'],
        ]);

        $cartItems = CartService::get();

        if (empty($cartItems)) {
            return redirect()->route('customer.browse')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $start = Carbon::parse($validated['rental_start_date']);
        $end = Carbon::parse($validated['rental_end_date']);
        $days = $start->diffInDays($end) + 1;
        $subtotalPerDay = CartService::subtotalPerDay();
        $totalAmount = $subtotalPerDay * $days;
        $amountPaid = $validated['payment_type'] === 'downpayment'
            ? round($totalAmount * 0.5, 2)
            : $totalAmount;

        DB::transaction(function () use ($validated, $cartItems, $totalAmount, $amountPaid) {
            $order = RentalOrder::create([
                'user_id' => auth()->id(),
                'order_date' => now()->toDateString(),
                'rental_start_date' => $validated['rental_start_date'],
                'rental_end_date' => $validated['rental_end_date'],
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'amount_paid' => $amountPaid,
                'remaining_balance' => max($totalAmount - $amountPaid, 0),
                'payment_type' => $validated['payment_type'],
            ]);

            foreach ($cartItems as $item) {
                RentalItem::create([
                    'order_id' => $order->order_id,
                    'gown_id' => $item['gown_id'],
                    'quantity' => $item['quantity'],
                    'price_per_day' => $item['price_per_day'],
                ]);
            }

            PaymentDetail::create([
                'order_id' => $order->order_id,
                'payment_method' => $validated['payment_method'],
                'amount' => $amountPaid,
                'payment_status' => 'pending_confirmation',
                'payment_date' => now()->toDateString(),
                'payment_type' => $validated['payment_type'] === 'full' ? 'full' : 'downpayment',
            ]);
        });

        CartService::clear();

        return redirect()->route('customer.orders')->with('success', 'Order placed successfully.');
    }
}
