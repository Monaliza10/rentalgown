@extends('layouts.app', ['title' => 'Checkout'])

@section('content')
<div class="panel">
    <h2 class="section-title">Checkout</h2>

    <form action="{{ route('customer.checkout.place') }}" method="POST" class="form-grid two-col">
        @csrf

        <label>Start Date</label>
        <label>End Date</label>
        <input type="date" name="rental_start_date" required>
        <input type="date" name="rental_end_date" required>

        <label>Payment Type</label>
        <label>Payment Method</label>
        <select name="payment_type" required>
            <option value="downpayment">Downpayment (50%)</option>
            <option value="full">Full Payment</option>
        </select>
        <select name="payment_method" required>
            <option value="Bank Transfer">Bank Transfer</option>
            <option value="Gcash">Gcash</option>
            <option value="Cash">Cash</option>
        </select>

        <div class="summary-box full-span">
            <h3>Order Summary</h3>
            @foreach($cartItems as $item)
                <div class="summary-row">
                    <span>{{ $item['name'] }} x{{ $item['quantity'] }}</span>
                    <span>&#8369;{{ number_format($item['price_per_day'] * $item['quantity'], 0) }}/day</span>
                </div>
            @endforeach
            <div class="summary-row">
                <strong>Subtotal per day</strong>
                <strong>&#8369;{{ number_format($subtotalPerDay, 0) }}</strong>
            </div>
            <small>Total amount and payable now will be computed automatically after you select rental dates.</small>
        </div>

        <a href="{{ route('customer.cart') }}" class="btn-muted">Back to Cart</a>
        <button type="submit" class="btn-primary">Place Order</button>
    </form>
</div>
@endsection
