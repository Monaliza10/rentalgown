@extends('layouts.app', ['title' => 'My Orders'])

@section('content')
<div class="panel">
    <h2 class="section-title">My Orders</h2>

    @forelse($orders as $order)
        <div class="order-card">
            <div class="summary-row">
                <strong>Order #{{ $order->order_id }}</strong>
                <span class="status">{{ ucfirst($order->status) }}</span>
            </div>
            <div class="summary-row">
                <span>Rental Period</span>
                <span>{{ $order->rental_start_date->format('M d, Y') }} to {{ $order->rental_end_date->format('M d, Y') }}</span>
            </div>
            <div class="summary-row">
                <span>Total Amount</span>
                <span>&#8369;{{ number_format($order->total_amount, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Amount Paid</span>
                <span>&#8369;{{ number_format($order->amount_paid, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Remaining Balance</span>
                <span>&#8369;{{ number_format($order->remaining_balance, 2) }}</span>
            </div>
        </div>
    @empty
        <p>You do not have rental orders yet.</p>
    @endforelse

    <div class="pagination-wrap">
        {{ $orders->links() }}
    </div>
</div>
@endsection
