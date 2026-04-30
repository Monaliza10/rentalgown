<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Rental Gown Management System' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @auth
        @if(auth()->user()->role === 'customer')
            <header class="topbar">
                <div class="brand">
                    <div class="brand-icon">&#9633;</div>
                    <div>
                        <h1>Gown Rental</h1>
                        <p>Customer Portal</p>
                    </div>
                </div>
                <nav class="topnav">
                    <a href="{{ route('customer.browse') }}" class="{{ request()->routeIs('customer.browse') ? 'active' : '' }}">Browse</a>
                    <a href="{{ route('customer.cart') }}" class="{{ request()->routeIs('customer.cart') ? 'active' : '' }}">Cart <span class="badge">{{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}</span></a>
                    <a href="{{ route('customer.orders') }}" class="{{ request()->routeIs('customer.orders') ? 'active' : '' }}">My Orders</a>
                </nav>
                <div class="userbox">
                    <span>{{ auth()->user()->full_name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="link-danger">Logout</button>
                    </form>
                </div>
            </header>
        @else
            <div class="system-strip">Rental Gown Management System</div>
            <header class="topbar topbar-admin">
                <div class="brand">
                    <div class="brand-icon">&#9638;</div>
                    <div>
                        <h1>Gown Rental</h1>
                        <p>Admin Dashboard</p>
                    </div>
                </div>
                <nav class="topnav admin-nav">
                    <a href="{{ route('admin.gowns.index') }}" class="{{ request()->routeIs('admin.gowns.*') ? 'active' : '' }}">Gowns</a>
                    <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Orders @if(($adminPendingOrders ?? 0) > 0)<span class="badge">{{ $adminPendingOrders }}</span>@endif</a>
                    <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">Payments @if(($adminPendingPayments ?? 0) > 0)<span class="badge">{{ $adminPendingPayments }}</span>@endif</a>
                    <a href="{{ route('admin.returns.index') }}" class="{{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">Returns</a>
                </nav>
                <div class="userbox">
                    <span>{{ auth()->user()->full_name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="link-danger">Logout</button>
                    </form>
                </div>
            </header>
        @endif
    @endauth

    <main class="page">
        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
</main>
@stack('scripts')
</body>
</html>
