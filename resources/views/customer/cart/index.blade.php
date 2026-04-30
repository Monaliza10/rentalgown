@extends('layouts.app', ['title' => 'Cart'])

@section('content')
<div class="panel">
    <h2 class="section-title">Shopping Cart</h2>

    @forelse($cartItems as $item)
        <div class="cart-item">
            <img src="{{ $item['image_url'] ?: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=400&q=80' }}" alt="{{ $item['name'] }}">
            <div class="cart-main">
                <h3>{{ $item['name'] }}</h3>
                <p>{{ $item['size'] }} | {{ $item['color'] }}</p>
                <span class="price">&#8369;{{ number_format($item['price_per_day'], 0) }}/day</span>
            </div>
            <div class="cart-actions">
                <form action="{{ route('customer.cart.update', $item['gown_id']) }}" method="POST" class="qty-form">
                    @csrf
                    @method('PATCH')
                    <input type="number" min="0" max="10" name="quantity" value="{{ $item['quantity'] }}">
                    <button type="submit" class="btn-outline">Update</button>
                </form>
                <form action="{{ route('customer.cart.remove', $item['gown_id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="link-danger">Remove</button>
                </form>
            </div>
        </div>
    @empty
        <p>Your cart is empty.</p>
    @endforelse

    <hr>
    <div class="summary-row">
        <span>Subtotal (per day):</span>
        <strong class="price">&#8369;{{ number_format($subtotalPerDay, 0) }}</strong>
    </div>

    <a href="{{ route('customer.checkout') }}" class="btn-primary block-btn">Proceed to Checkout</a>
</div>
@endsection
