@extends('layouts.app', ['title' => 'Admin Dashboard'])

@section('content')
<div class="cards-grid stats-grid">
    <div class="panel stat"><h3>Total Orders</h3><p>{{ $totalOrders }}</p></div>
    <div class="panel stat"><h3>Pending Orders</h3><p>{{ $pendingOrders }}</p></div>
    <div class="panel stat"><h3>Revenue Collected</h3><p>&#8369;{{ number_format($totalRevenue, 2) }}</p></div>
    <div class="panel stat"><h3>Available Gowns</h3><p>{{ $activeGowns }}</p></div>
    <div class="panel stat"><h3>Returns Recorded</h3><p>{{ $returnRecords }}</p></div>
</div>
@endsection
