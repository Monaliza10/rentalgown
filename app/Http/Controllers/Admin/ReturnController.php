<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalOrder;
use App\Models\ReturnDetail;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function index(): View
    {
        $returnRecords = ReturnDetail::query()
            ->with('order.user')
            ->latest('return_id')
            ->paginate(10);

        $eligibleOrders = RentalOrder::query()
            ->whereIn('status', ['approved', 'paid'])
            ->whereDoesntHave('returnDetails')
            ->with('user')
            ->latest('order_id')
            ->get();

        return view('admin.returns.index', [
            'returnRecords' => $returnRecords,
            'eligibleOrders' => $eligibleOrders,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:rental_orders,order_id'],
            'actual_return_date' => ['required', 'date'],
            'condition' => ['required', 'in:Excellent,Good,Damaged'],
            'late_fee_per_day' => ['required', 'numeric', 'min:0'],
            'damage_fee' => ['required', 'numeric', 'min:0'],
        ]);

        $order = RentalOrder::findOrFail((int) $validated['order_id']);
        $actualDate = Carbon::parse($validated['actual_return_date']);
        $expectedDate = Carbon::parse($order->rental_end_date);
        $lateDays = max($expectedDate->diffInDays($actualDate, false), 0);
        $lateFee = $lateDays * (float) $validated['late_fee_per_day'];

        ReturnDetail::updateOrCreate(
            ['order_id' => $order->order_id],
            [
                'actual_return_date' => $validated['actual_return_date'],
                'condition' => $validated['condition'],
                'late_fee' => $lateFee,
                'damage_fee' => $validated['damage_fee'],
                'status' => 'processed',
            ]
        );

        $order->update(['status' => 'returned']);

        return redirect()->route('admin.returns.index')->with('success', 'Return record created.');
    }
}
