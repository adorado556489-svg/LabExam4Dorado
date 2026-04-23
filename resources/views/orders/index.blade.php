@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="page-header">
    <h1>Order Summary</h1>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Create Order</a>
</div>

<div class="card" style="margin-bottom:14px;">
    <div class="card-body">
        <form method="GET" class="search-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Customer or rice menu...">
            <select name="status">
                <option value="">All Status</option>
                @foreach(['Pending', 'Processing', 'Completed'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Clear</a>
        </form>
    </div>
</div>

<div class="card">
    <table>
        <thead>
        <tr>
            <th>Order #</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Rice Product</th>
            <th>Qty (kg)</th>
            <th>Total</th>
            <th>Status</th>
            <th>Payment</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>{{ optional($order->order_date)->format('M d, Y') ?? $order->created_at->format('M d, Y') }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->menu->name ?? 'N/A' }}</td>
                <td>{{ number_format($order->quantity, 2) }}</td>
                <td>PHP {{ number_format($order->total_cost, 2) }}</td>
                <td>
                    <span class="badge badge-{{ $order->status === 'Completed' ? 'success' : ($order->status === 'Processing' ? 'info' : 'warning') }}">
                        {{ $order->status }}
                    </span>
                </td>
                <td>
                    @if($order->payment)
                        <span class="badge badge-{{ $order->payment->status === 'Paid' ? 'success' : ($order->payment->status === 'Partial' ? 'warning' : 'danger') }}">
                            {{ $order->payment->status }}
                        </span>
                    @else
                        <span class="badge badge-secondary">No Payment</span>
                    @endif
                </td>
                <td>
                    <div class="actions">
                        <a class="btn btn-info btn-sm" href="{{ route('orders.show', $order) }}">View</a>
                        <a class="btn btn-warning btn-sm" href="{{ route('orders.edit', $order) }}">Edit</a>
                        <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Delete this order?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center" style="padding:20px;">No orders yet.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    @if($orders->hasPages())
        <div class="card-body">{{ $orders->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
<div>
    <!-- He who is contented is rich. - Laozi -->
</div>
