@extends('layouts.app')

@section('title', 'Payment Receipt')

@section('content')
<div class="page-header">
    <h1>Payment #{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</h1>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">← Back</a>
    </div>
</div>

<div style="max-width:500px;">
    <div class="card">
        <div class="card-header" style="background:#2e7d32;color:white;text-align:center;font-size:16px;">
            🌾 Rice Ordering System — Official Receipt
        </div>
        <div class="card-body">
            <div style="text-align:center;margin-bottom:14px;padding-bottom:14px;border-bottom:1px dashed #ddd;">
                <div style="font-size:12px;color:#999;">Receipt #{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }} &nbsp;|&nbsp; {{ $payment->created_at->format('M d, Y g:i A') }}</div>
            </div>

            <table style="width:100%;font-size:13px;">
                <tr><td style="color:#777;padding:5px 0;">Customer:</td><td><strong>{{ $payment->order->customer_name ?? '—' }}</strong></td></tr>
                <tr><td style="color:#777;padding:5px 0;">Order #:</td>
                    <td><a href="{{ route('orders.show', $payment->order_id) }}" style="color:#2e7d32;">#{{ str_pad($payment->order_id, 4, '0', STR_PAD_LEFT) }}</a></td></tr>
                <tr><td style="color:#777;padding:5px 0;">Rice Product:</td><td>{{ $payment->order->menu->name ?? '—' }}</td></tr>
                <tr><td style="color:#777;padding:5px 0;">Qty:</td><td>{{ $payment->order->quantity ?? '—' }} kg</td></tr>
                <tr><td colspan="2"><hr style="border:none;border-top:1px dashed #ddd;margin:8px 0;"></td></tr>
                <tr><td style="color:#777;padding:5px 0;">Amount Due:</td>
                    <td class="price">₱{{ number_format($payment->amount_due, 2) }}</td></tr>
                <tr><td style="color:#777;padding:5px 0;">Amount Paid:</td>
                    <td class="price" style="color:#2e7d32;">₱{{ number_format($payment->amount_paid, 2) }}</td></tr>
                <tr><td style="color:#777;padding:5px 0;">Balance:</td>
                    <td class="price" style="color:{{ $payment->balance > 0 ? '#c62828' : '#2e7d32' }};">₱{{ number_format($payment->balance, 2) }}</td></tr>
                <tr><td style="color:#777;padding:5px 0;">Change Given:</td>
                    <td class="price">₱{{ number_format($payment->change_given, 2) }}</td></tr>
                <tr><td colspan="2"><hr style="border:none;border-top:1px dashed #ddd;margin:8px 0;"></td></tr>
                <tr><td style="color:#777;padding:5px 0;">Method:</td><td>{{ $payment->payment_method }}</td></tr>
                <tr><td style="color:#777;padding:5px 0;">Status:</td>
                    <td><span class="badge badge-{{ $payment->status === 'Paid' ? 'success' : ($payment->status === 'Partial' ? 'warning' : 'danger') }}">{{ $payment->status }}</span></td></tr>
                @if($payment->notes)
                <tr><td style="color:#777;padding:5px 0;">Notes:</td><td style="color:#555;">{{ $payment->notes }}</td></tr>
                @endif
            </table>

            <hr class="divider">
            <div style="display:flex;gap:8px;">
                <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
                <a href="{{ route('payments.create') }}" class="btn btn-secondary btn-sm">New Payment</a>
            </div>
        </div>
    </div>
</div>
@endsection
