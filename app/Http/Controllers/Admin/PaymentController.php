<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentDetail;
use App\Models\RentalOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = PaymentDetail::query()
            ->with('order.user')
            ->latest('payment_id')
            ->paginate(10);

        return view('admin.payments.index', [
            'payments' => $payments,
        ]);
    }

    public function approve(PaymentDetail $payment): RedirectResponse
    {
        DB::transaction(function () use ($payment) {
            $payment->update(['payment_status' => 'approved']);

            /** @var RentalOrder $order */
            $order = $payment->order;
            if (!$order) {
                return;
            }

            $totalApproved = $order->payments()->where('payment_status', 'approved')->sum('amount');
            $order->update([
                'amount_paid' => $totalApproved,
                'remaining_balance' => max((float) $order->total_amount - (float) $totalApproved, 0),
                'status' => $totalApproved >= (float) $order->total_amount ? 'paid' : $order->status,
            ]);
        });

        return redirect()->route('admin.payments.index')->with('success', 'Payment approved.');
    }

    public function reject(PaymentDetail $payment): RedirectResponse
    {
        $payment->update(['payment_status' => 'rejected']);

        return redirect()->route('admin.payments.index')->with('success', 'Payment rejected.');
    }
}
