@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="num">{{ $menuCount }}</div>
        <div class="label">Rice Products</div>
    </div>
    <div class="stat-card">
        <div class="num">{{ $orderCount }}</div>
        <div class="label">Total Orders</div>
    </div>
    <div class="stat-card">
        <div class="num">PHP {{ number_format($totalSales, 2) }}</div>
        <div class="label">Total Collections</div>
    </div>
    <div class="stat-card">
        <div class="num" style="color:#c62828;">PHP {{ number_format($totalBalance, 2) }}</div>
        <div class="label">Outstanding Balance</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
    <div class="card">
        <div class="card-header">Order Status</div>
        <div class="card-body">
            <p><strong>Pending:</strong> {{ $pendingOrders }}</p>
            <p><strong>Processing:</strong> {{ $processingOrders }}</p>
            <p><strong>Completed:</strong> {{ $completedOrders }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-header">Inventory Alerts</div>
        <div class="card-body">
            <p><strong>Low stock products:</strong> {{ $lowStockCount }}</p>
            <a href="{{ route('menu.index') }}" class="btn btn-info btn-sm mt-2">View Inventory</a>
        </div>
    </div>
</div>
@endsection
