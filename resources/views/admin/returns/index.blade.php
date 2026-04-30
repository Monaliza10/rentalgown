@extends('layouts.app', ['title' => 'Returns'])

@section('content')
<section class="panel admin-panel">
    <div class="admin-header-row">
        <h2 class="section-title">Manage Returns</h2>
        <a href="#return-form" class="btn-primary small">+ Process Return</a>
    </div>

    <div id="return-form" class="return-form-wrap">
        <h3>Process Gown Return</h3>
        <form method="POST" action="{{ route('admin.returns.store') }}" class="form-grid two-col">
            @csrf

            <label class="full-span">Select Order</label>
            <select class="full-span" name="order_id" required>
                <option value="">Choose an order</option>
                @foreach($eligibleOrders as $order)
                    <option value="{{ $order->order_id }}">
                        ORD-{{ now()->year }}-{{ str_pad($order->order_id, 3, '0', STR_PAD_LEFT) }} - {{ $order->user?->full_name }}
                    </option>
                @endforeach
            </select>

            <label>Actual Return Date</label>
            <label>Gown Condition</label>
            <input type="date" name="actual_return_date" required>
            <select name="condition" required>
                <option value="Excellent">Excellent</option>
                <option value="Good">Good</option>
                <option value="Damaged">Damaged</option>
            </select>

            <label>Late Fee per Day (&#8369;)</label>
            <label>Damage Fee (&#8369;)</label>
            <input type="number" name="late_fee_per_day" value="500" min="0" step="0.01" required>
            <input type="number" name="damage_fee" value="0" min="0" step="0.01" required>

            <button type="button" class="btn-muted">Cancel</button>
            <button type="submit" class="btn-primary">Create Return Record</button>
        </form>
    </div>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>ORDER #</th>
                <th>CUSTOMER</th>
                <th>EXPECTED RETURN</th>
                <th>ACTUAL RETURN</th>
                <th>CONDITION</th>
                <th>FEES</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($returnRecords as $record)
                <tr>
                    <td>ORD-{{ now()->year }}-{{ str_pad($record->order_id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $record->order?->user?->full_name }}</td>
                    <td>{{ $record->order?->rental_end_date?->format('M d, Y') }}</td>
                    <td>{{ $record->actual_return_date?->format('M d, Y') }}</td>
                    <td>{{ $record->condition }}</td>
                    <td>&#8369;{{ number_format($record->late_fee + $record->damage_fee, 0) }}</td>
                    <td><span class="status-chip success">{{ strtoupper($record->status) }}</span></td>
                    <td class="small-txt">-</td>
                </tr>
            @empty
                <tr><td colspan="8" class="center">No returns processed yet</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $returnRecords->links() }}
</section>
@endsection
