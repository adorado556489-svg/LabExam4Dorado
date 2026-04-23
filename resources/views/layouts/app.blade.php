<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rice Ordering System')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            background: #f5f5f5;
            color: #333;
        }

        /* TOP NAV */
        .navbar {
            background: #2e7d32;
            color: white;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 50px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .navbar-brand {
            font-size: 18px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .navbar-right span { color: #c8e6c9; }

        .btn-logout {
            background: #c62828;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-logout:hover { background: #b71c1c; }

        /* SIDEBAR */
        .layout {
            display: flex;
            min-height: calc(100vh - 50px);
        }

        .sidebar {
            width: 200px;
            background: #fff;
            border-right: 1px solid #ddd;
            padding: 16px 0;
            flex-shrink: 0;
        }

        .sidebar a {
            display: block;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
            border-left: 3px solid transparent;
            font-size: 13px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #e8f5e9;
            border-left-color: #2e7d32;
            color: #2e7d32;
            font-weight: bold;
        }

        .sidebar .nav-section {
            font-size: 11px;
            text-transform: uppercase;
            color: #999;
            padding: 10px 20px 4px;
            letter-spacing: 1px;
            margin-top: 8px;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 20px;
            overflow-x: auto;
        }

        /* PAGE HEADER */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid #2e7d32;
        }

        .page-header h1 {
            font-size: 20px;
            color: #2e7d32;
        }

        /* ALERTS */
        .alert {
            padding: 10px 14px;
            border-radius: 3px;
            margin-bottom: 16px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success { background: #e8f5e9; border: 1px solid #a5d6a7; color: #2e7d32; }
        .alert-danger  { background: #ffebee; border: 1px solid #ef9a9a; color: #c62828; }
        .alert-warning { background: #fff8e1; border: 1px solid #ffe082; color: #f57f17; }

        /* CARDS */
        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }

        .card-header {
            background: #f9f9f9;
            border-bottom: 1px solid #ddd;
            padding: 10px 16px;
            font-weight: bold;
            font-size: 14px;
        }

        .card-body { padding: 16px; }

        /* STAT CARDS */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 16px;
            text-align: center;
        }

        .stat-card .num {
            font-size: 28px;
            font-weight: bold;
            color: #2e7d32;
        }

        .stat-card .label {
            font-size: 12px;
            color: #777;
            margin-top: 4px;
        }

        /* BUTTONS */
        .btn {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 3px;
            font-size: 13px;
            cursor: pointer;
            border: none;
            text-decoration: none;
            font-family: Arial, sans-serif;
        }

        .btn-primary   { background: #2e7d32; color: white; }
        .btn-primary:hover { background: #1b5e20; color: white; }
        .btn-secondary { background: #757575; color: white; }
        .btn-secondary:hover { background: #616161; color: white; }
        .btn-warning   { background: #f57f17; color: white; }
        .btn-warning:hover { background: #e65100; color: white; }
        .btn-danger    { background: #c62828; color: white; }
        .btn-danger:hover { background: #b71c1c; color: white; }
        .btn-info      { background: #0277bd; color: white; }
        .btn-info:hover { background: #01579b; color: white; }
        .btn-sm        { padding: 4px 10px; font-size: 12px; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th {
            background: #2e7d32;
            color: white;
            padding: 9px 12px;
            text-align: left;
            font-weight: normal;
        }
        tbody tr { border-bottom: 1px solid #eee; }
        tbody tr:hover { background: #f9f9f9; }
        tbody td { padding: 8px 12px; vertical-align: middle; }
        tfoot td { padding: 8px 12px; font-weight: bold; background: #f5f5f5; }

        /* FORMS */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 14px;
        }

        .form-group.full { grid-column: 1 / -1; }

        label {
            font-size: 12px;
            font-weight: bold;
            color: #555;
        }

        input[type=text], input[type=email], input[type=password],
        input[type=number], input[type=date], select, textarea {
            border: 1px solid #ccc;
            border-radius: 3px;
            padding: 7px 10px;
            font-size: 13px;
            font-family: Arial, sans-serif;
            width: 100%;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2e7d32;
        }

        .is-invalid { border-color: #c62828 !important; }
        .invalid-feedback { color: #c62828; font-size: 11px; margin-top: 2px; }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .badge-warning { background: #fff8e1; color: #f57f17; border: 1px solid #ffe082; }
        .badge-danger  { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }
        .badge-info    { background: #e3f2fd; color: #0277bd; border: 1px solid #90caf9; }
        .badge-secondary { background: #f5f5f5; color: #666; border: 1px solid #ddd; }

        /* ACTIONS */
        .actions { display: flex; gap: 4px; }

        /* SEARCH */
        .search-bar {
            display: flex;
            gap: 8px;
            margin-bottom: 14px;
            align-items: center;
        }

        .search-bar input { max-width: 280px; }

        /* PAGINATION */
        .pagination { display: flex; gap: 4px; margin-top: 14px; justify-content: flex-end; }
        .pagination a, .pagination span {
            padding: 4px 10px; border: 1px solid #ddd; border-radius: 3px;
            font-size: 12px; text-decoration: none; color: #333;
        }
        .pagination .active span { background: #2e7d32; color: white; border-color: #2e7d32; }
        .pagination a:hover { background: #e8f5e9; }

        /* MISC */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .mt-2 { margin-top: 8px; }
        .mt-3 { margin-top: 14px; }
        .mb-2 { margin-bottom: 8px; }
        .price { font-weight: bold; }
        .divider { border: none; border-top: 1px solid #eee; margin: 14px 0; }
    </style>
</head>
<body>

<nav class="navbar">
    <a class="navbar-brand" href="{{ route('dashboard') }}">🌾 Rice Ordering System</a>
    <div class="navbar-right">
        <span>Welcome, {{ auth()->user()->name ?? 'Admin' }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</nav>

<div class="layout">
    <div class="sidebar">
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

        <div class="nav-section">Inventory</div>
        <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">Rice Menu</a>

        <div class="nav-section">Transactions</div>
        <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">Orders</a>
        <a href="{{ route('orders.create') }}" class="{{ request()->routeIs('orders.create') ? 'active' : '' }}">New Order</a>
        <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">Payments</a>
    </div>

    <div class="main">
        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">✗ {{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">⚠ {{ session('warning') }}</div>
        @endif

        @yield('content')
    </div>
</div>

<script>
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => el.remove());
    }, 5000);
</script>
</body>
</html>
