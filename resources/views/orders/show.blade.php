@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="page-header">
    <h1>Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h1>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">Edit</a>
        @if(!$order->payment)
            <a href="{{ route('payments.create', ['order_id' => $order->id]) }}" class="btn btn-primary">Process Payment</a>
        @endif
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:950px;">
    <div class="card">
        <div class="card-header">Order Information</div>
        <div class="card-body">
            <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
            <p><strong>Contact:</strong> {{ $order->customer_contact ?: '-' }}</p>
            <p><strong>Rice Item:</strong> {{ $order->menu->name ?? 'N/A' }}</p>
            <p><strong>Quantity:</strong> {{ number_format($order->quantity, 2) }} kg</p>
            <p><strong>Price per Kilo:</strong> PHP {{ number_format($order->unit_price, 2) }}</p>
            <p><strong>Total Cost:</strong> PHP {{ number_format($order->total_cost, 2) }}</p>
            <p><strong>Status:</strong>
                <span class="badge badge-{{ $order->status === 'Completed' ? 'success' : ($order->status === 'Processing' ? 'info' : 'warning') }}">
                    {{ $order->status }}
                </span>
            </p>
            <p><strong>Order Date:</strong> {{ optional($order->order_date)->format('M d, Y') ?? '-' }}</p>
            <p><strong>Notes:</strong> {{ $order->notes ?: '-' }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Payment Summary</div>
        <div class="card-body">
            @if($order->payment)
                <p><strong>Amount Due:</strong> PHP {{ number_format($order->payment->amount_due, 2) }}</p>
                <p><strong>Amount Paid:</strong> PHP {{ number_format($order->payment->amount_paid, 2) }}</p>
                <p><strong>Balance:</strong> PHP {{ number_format($order->payment->balance, 2) }}</p>
                <p><strong>Change:</strong> PHP {{ number_format($order->payment->change_given, 2) }}</p>
                <p><strong>Status:</strong>
                    <span class="badge badge-{{ $order->payment->status === 'Paid' ? 'success' : ($order->payment->status === 'Partial' ? 'warning' : 'danger') }}">
                        {{ $order->payment->status }}
                    </span>
                </p>
                <a href="{{ route('payments.show', $order->payment) }}" class="btn btn-info btn-sm">View Payment</a>
            @else
                <p>No payment record for this order yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
<div>
    <!-- Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh -->
</div>
