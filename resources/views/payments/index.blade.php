@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="page-header">
    <h1>Payment Transactions</h1>
    <a href="{{ route('payments.create') }}" class="btn btn-primary">+ Process Payment</a>
</div>

<!-- Summary row -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:16px;">
    <div class="stat-card">
        <div class="num" style="font-size:20px;">₱{{ number_format($totalPaid, 2) }}</div>
        <div class="label">Total Collected</div>
    </div>
    <div class="stat-card">
        <div class="num" style="font-size:20px;color:#c62828;">₱{{ number_format($totalBalance, 2) }}</div>
        <div class="label">Outstanding Balance</div>
    </div>
    <div class="stat-card">
        <div class="num">{{ $totalTransactions }}</div>
        <div class="label">Transactions</div>
    </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:14px;">
    <div class="card-body" style="padding:12px 16px;">
        <form method="GET" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <input type="text" name="search" placeholder="Customer or order #..." value="{{ request('search') }}" style="width:220px;">
            <select name="status" style="width:150px;">
                <option value="">All Statuses</option>
                @foreach(['Paid','Partial','Unpaid'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" style="width:145px;">
            <input type="date" name="date_to" value="{{ request('date_to') }}" style="width:145px;">
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request()->hasAny(['search','status','date_from','date_to']))
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Payment #</th>
                <th>Order #</th>
                <th>Customer</th>
                <th>Amount Due</th>
                <th>Amount Paid</th>
                <th>Balance</th>
                <th>Change</th>
                <th>Method</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td><strong>#{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                <td><a href="{{ route('orders.show', $payment->order_id) }}" style="color:#2e7d32;">#{{ str_pad($payment->order_id, 4, '0', STR_PAD_LEFT) }}</a></td>
                <td>{{ $payment->order->customer_name ?? '—' }}</td>
                <td>₱{{ number_format($payment->amount_due, 2) }}</td>
                <td class="price" style="color:#2e7d32;">₱{{ number_format($payment->amount_paid, 2) }}</td>
                <td class="price" style="color:{{ $payment->balance > 0 ? '#c62828' : '#2e7d32' }};">₱{{ number_format($payment->balance, 2) }}</td>
                <td>₱{{ number_format($payment->change_given, 2) }}</td>
                <td>{{ $payment->payment_method }}</td>
                <td>
                    <span class="badge badge-{{ $payment->status === 'Paid' ? 'success' : ($payment->status === 'Partial' ? 'warning' : 'danger') }}">
                        {{ $payment->status }}
                    </span>
                </td>
                <td style="font-size:12px;color:#777;">{{ $payment->created_at->format('M d, Y') }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="text-center" style="padding:30px;color:#aaa;">No payment records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($payments->hasPages())
    <div class="card-body">{{ $payments->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
