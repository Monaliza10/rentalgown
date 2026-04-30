<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\GownDetail;
use App\Support\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('customer.cart.index', [
            'cartItems' => CartService::get(),
            'subtotalPerDay' => CartService::subtotalPerDay(),
            'cartCount' => CartService::count(),
        ]);
    }

    public function add(Request $request, GownDetail $gown): RedirectResponse
    {
        $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        CartService::add($gown, (int) $request->input('quantity', 1));

        return redirect()->route('customer.cart')->with('success', 'Item added to cart.');
    }

    public function update(Request $request, int $gownId): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        CartService::updateQuantity($gownId, (int) $validated['quantity']);

        return redirect()->route('customer.cart');
    }

    public function remove(int $gownId): RedirectResponse
    {
        CartService::remove($gownId);

        return redirect()->route('customer.cart')->with('success', 'Item removed from cart.');
    }
}
