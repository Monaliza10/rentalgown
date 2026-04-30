@extends('layouts.app', ['title' => 'Orders'])

@section('content')
<section class="panel admin-panel">
    <div class="admin-header-row">
        <h2 class="section-title">Manage Orders</h2>
    </div>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>ORDER #</th>
                <th>CUSTOMER</th>
                <th>RENTAL PERIOD</th>
                <th>ITEMS</th>
                <th>TOTAL</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>
                        ORD-{{ now()->year }}-{{ str_pad($order->order_id, 3, '0', STR_PAD_LEFT) }}
                        <div class="small-txt">{{ $order->order_date?->format('M d, Y') }}</div>
                    </td>
                    <td>
                        {{ $order->user?->full_name }}
                        <div class="small-txt">{{ $order->user?->email }}</div>
                    </td>
                    <td>
                        {{ $order->rental_start_date?->format('M d') }} - {{ $order->rental_end_date?->format('M d, Y') }}
                        <div class="small-txt">{{ $order->rental_start_date && $order->rental_end_date ? ($order->rental_start_date->diffInDays($order->rental_end_date) + 1) : 0 }} days</div>
                    </td>
                    <td>
                        @foreach($order->items as $item)
                            <div>{{ $item->gown?->name }} (x{{ $item->quantity }})</div>
                        @endforeach
                    </td>
                    <td class="txt-primary">&#8369;{{ number_format($order->total_amount, 0) }}</td>
                    <td><span class="status-chip warning">{{ strtoupper($order->status) }}</span></td>
                    <td class="actions icon-actions">
                        <form method="POST" action="{{ route('admin.orders.approve', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="icon-link success">&#10003;</button>
                        </form>
                        <form method="POST" action="{{ route('admin.orders.reject', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="icon-link danger">&#10005;</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="center">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $orders->links() }}
</section>
@endsection
