@extends('layouts.app')

@section('title', isset($payment) ? 'Edit Payment' : 'Process Payment')

@section('content')
<div class="page-header">
    <h1>{{ isset($payment) ? 'Edit Payment' : 'Process Payment' }}</h1>
    <a href="{{ route('payments.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:16px;align-items:start;max-width:900px;">
    <!-- Payment Form -->
    <div class="card">
        <div class="card-header">Payment Details</div>
        <div class="card-body">
            <form method="POST" action="{{ isset($payment) ? route('payments.update', $payment) : route('payments.store') }}" id="payForm">
                @csrf
                @isset($payment) @method('PUT') @endisset

                <div class="form-row">
                    <div class="form-group full">
                        <label>Order *</label>
                        <select name="order_id" id="orderSelect" class="{{ $errors->has('order_id') ? 'is-invalid' : '' }}" required {{ isset($payment) ? 'disabled' : '' }}>
                            <option value="">-- Select Order --</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}"
                                    data-total="{{ $order->total_cost }}"
                                    data-customer="{{ $order->customer_name }}"
                                    {{ old('order_id', $payment->order_id ?? request('order_id')) == $order->id ? 'selected' : '' }}>
                                    #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }} — {{ $order->customer_name }} — ₱{{ number_format($order->total_cost, 2) }} ({{ $order->menu->name ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @isset($payment)
                            <input type="hidden" name="order_id" value="{{ $payment->order_id }}">
                        @endisset
                        @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>Amount Due (₱)</label>
                        <input type="number" id="amountDueInput" name="amount_due"
                            value="{{ old('amount_due', $payment->amount_due ?? '') }}"
                            step="0.01" readonly style="background:#f9f9f9;">
                    </div>

                    <div class="form-group">
                        <label>Payment Method *</label>
                        <select name="payment_method">
                            @foreach(['Cash','GCash','Maya','Bank Transfer','Credit Card','Cheque'] as $m)
                                <option value="{{ $m }}" {{ old('payment_method', $payment->payment_method ?? 'Cash') == $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Amount Tendered (₱) *</label>
                        <input type="number" name="amount_paid" id="amountPaidInput"
                            class="{{ $errors->has('amount_paid') ? 'is-invalid' : '' }}"
                            value="{{ old('amount_paid', $payment->amount_paid ?? '') }}"
                            step="0.01" min="0" placeholder="0.00" required>
                        @error('amount_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>Payment Status *</label>
                        <select name="status" id="statusSelect">
                            @foreach(['Paid','Partial','Unpaid'] as $s)
                                <option value="{{ $s }}" {{ old('status', $payment->status ?? 'Unpaid') == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Payment Date</label>
                        <input type="date" name="payment_date"
                            value="{{ old('payment_date', isset($payment) ? $payment->created_at->format('Y-m-d') : now()->format('Y-m-d')) }}">
                    </div>

                    <div class="form-group full">
                        <label>Notes</label>
                        <input type="text" name="notes"
                            value="{{ old('notes', $payment->notes ?? '') }}"
                            placeholder="Additional payment notes...">
                    </div>
                </div>

                <hr class="divider">
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary">
                        {{ isset($payment) ? 'Update Payment' : 'Record Payment' }}
                    </button>
                    <a href="{{ route('payments.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Calculation Panel -->
    <div class="card">
        <div class="card-header">Payment Calculator</div>
        <div class="card-body">
            <table style="width:100%;font-size:13px;">
                <tr style="border-bottom:1px solid #eee;">
                    <td style="color:#777;padding:8px 0;">Customer:</td>
                    <td id="calcCustomer" style="font-weight:bold;">—</td>
                </tr>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="color:#777;padding:8px 0;">Amount Due:</td>
                    <td id="calcDue" style="font-weight:bold;">₱0.00</td>
                </tr>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="color:#777;padding:8px 0;">Amount Paid:</td>
                    <td id="calcPaid" style="color:#2e7d32;font-weight:bold;">₱0.00</td>
                </tr>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="color:#777;padding:8px 0;">Balance:</td>
                    <td id="calcBalance" style="font-weight:bold;">₱0.00</td>
                </tr>
                <tr>
                    <td style="color:#777;padding:8px 0;">Change:</td>
                    <td id="calcChange" style="color:#2e7d32;font-weight:bold;font-size:16px;">₱0.00</td>
                </tr>
            </table>

            <hr class="divider">
            <div id="calcStatus" style="text-align:center;padding:8px;border-radius:3px;background:#f5f5f5;font-size:12px;color:#777;">
                Select an order to begin
            </div>

            <!-- Hidden fields to store computed values -->
            <input type="hidden" name="balance" id="balanceInput">
            <input type="hidden" name="change_given" id="changeInput">
        </div>
    </div>
</div>

<script>
const orderSelect = document.getElementById('orderSelect');
const amountDue = document.getElementById('amountDueInput');
const amountPaid = document.getElementById('amountPaidInput');
const statusSelect = document.getElementById('statusSelect');

function fmt(n) {
    return '₱' + parseFloat(n || 0).toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
}

function calculate() {
    const due = parseFloat(amountDue.value) || 0;
    const paid = parseFloat(amountPaid.value) || 0;
    const balance = Math.max(0, due - paid);
    const change = Math.max(0, paid - due);

    document.getElementById('calcDue').textContent = fmt(due);
    document.getElementById('calcPaid').textContent = fmt(paid);
    document.getElementById('calcBalance').textContent = fmt(balance);
    document.getElementById('calcBalance').style.color = balance > 0 ? '#c62828' : '#2e7d32';
    document.getElementById('calcChange').textContent = fmt(change);
    document.getElementById('balanceInput').value = balance.toFixed(2);
    document.getElementById('changeInput').value = change.toFixed(2);

    // Auto-suggest status
    if (paid >= due && due > 0) {
        statusSelect.value = 'Paid';
        document.getElementById('calcStatus').textContent = '✓ Fully Paid';
        document.getElementById('calcStatus').style.background = '#e8f5e9';
        document.getElementById('calcStatus').style.color = '#2e7d32';
    } else if (paid > 0 && paid < due) {
        statusSelect.value = 'Partial';
        document.getElementById('calcStatus').textContent = '⚠ Partial Payment';
        document.getElementById('calcStatus').style.background = '#fff8e1';
        document.getElementById('calcStatus').style.color = '#f57f17';
    } else {
        document.getElementById('calcStatus').textContent = '✗ Unpaid';
        document.getElementById('calcStatus').style.background = '#ffebee';
        document.getElementById('calcStatus').style.color = '#c62828';
    }
}

orderSelect.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const total = opt.dataset.total || 0;
    const customer = opt.dataset.customer || '—';
    amountDue.value = parseFloat(total).toFixed(2);
    document.getElementById('calcCustomer').textContent = customer;
    calculate();
});

amountPaid.addEventListener('input', calculate);

// Init
calculate();
if (orderSelect.value) {
    const opt = orderSelect.options[orderSelect.selectedIndex];
    document.getElementById('calcCustomer').textContent = opt.dataset.customer || '—';
}
</script>
@endsection
