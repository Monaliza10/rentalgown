<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GownDetail;
use App\Models\RentalOrder;
use App\Models\ReturnDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard.index', [
            'totalOrders' => RentalOrder::count(),
            'pendingOrders' => RentalOrder::where('status', 'pending')->count(),
            'totalRevenue' => RentalOrder::sum('amount_paid'),
            'activeGowns' => GownDetail::where('availability_status', true)->count(),
            'returnRecords' => ReturnDetail::count(),
        ]);
    }
}
