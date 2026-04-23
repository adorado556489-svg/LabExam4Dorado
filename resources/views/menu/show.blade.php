@extends('layouts.app')

@section('title', $menu->name)

@section('content')
<div class="page-header">
    <h1>{{ $menu->name }}</h1>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('menu.edit', $menu) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('menu.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:800px;">
    <div class="card">
        <div class="card-header">Product Details</div>
        <div class="card-body">
            <table style="width:100%;">
                <tr><td style="width:40%;color:#777;padding:6px 0;">Name</td><td><strong>{{ $menu->name }}</strong></td></tr>
                <tr><td style="color:#777;padding:6px 0;">Category</td><td>{{ $menu->category }}</td></tr>
                <tr><td style="color:#777;padding:6px 0;">Price / kg</td><td class="price">₱{{ number_format($menu->price_per_kg, 2) }}</td></tr>
                <tr><td style="color:#777;padding:6px 0;">Stock</td>
                    <td>
                        {{ $menu->stock_kg }} kg
                        @if($menu->stock_kg <= 10)
                            <span class="badge badge-danger">Low Stock</span>
                        @endif
                    </td>
                </tr>
                <tr><td style="color:#777;padding:6px 0;">Origin</td><td>{{ $menu->origin ?? '—' }}</td></tr>
                <tr><td style="color:#777;padding:6px 0;">Status</td>
                    <td>
                        @if($menu->is_available)
                            <span class="badge badge-success">Available</span>
                        @else
                            <span class="badge badge-secondary">Unavailable</span>
                        @endif
                    </td>
                </tr>
                @if($menu->description)
                <tr><td style="color:#777;padding:6px 0;vertical-align:top;">Description</td><td style="color:#555;">{{ $menu->description }}</td></tr>
                @endif
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Order History (Last 10)</div>
        <table>
            <thead>
                <tr><th>Order #</th><th>Qty (kg)</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($menu->orders()->latest()->take(10)->get() as $order)
                <tr>
                    <td>#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>₱{{ number_format($order->total_cost, 2) }}</td>
                    <td><span class="badge badge-{{ $order->status === 'Completed' ? 'success' : ($order->status === 'Processing' ? 'info' : 'warning') }}">{{ $order->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center" style="padding:16px;color:#aaa;">No orders yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
