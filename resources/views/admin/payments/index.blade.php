@extends('layouts.app', ['title' => 'Payments'])

@section('content')
<section class="panel admin-panel">
    <div class="admin-header-row">
        <h2 class="section-title">Manage Payments</h2>
    </div>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>PAYMENT DATE</th>
                <th>ORDER #</th>
                <th>CUSTOMER</th>
                <th>TYPE</th>
                <th>METHOD</th>
                <th>AMOUNT</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date?->format('M d, Y') }} 16:00</td>
                    <td>ORD-{{ now()->year }}-{{ str_pad($payment->order_id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        {{ $payment->order?->user?->full_name }}
                        <div class="small-txt">{{ $payment->order?->user?->email }}</div>
                    </td>
                    <td>{{ $payment->payment_type === 'downpayment' ? 'Downpayment (50%)' : ucfirst($payment->payment_type) }}</td>
                    <td>{{ $payment->payment_method }}</td>
                    <td class="txt-primary">&#8369;{{ number_format($payment->amount, 0) }}</td>
                    <td><span class="status-chip warning">{{ strtoupper(str_replace('_', ' ', $payment->payment_status)) }}</span></td>
                    <td class="actions icon-actions">
                        <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="icon-link success">&#10003;</button>
                        </form>
                        <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="icon-link danger">&#10005;</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="center">No payment records yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $payments->links() }}
</section>
@endsection
