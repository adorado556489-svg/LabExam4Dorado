@extends('layouts.app')

@section('title', isset($order) ? 'Edit Order' : 'Create Order')

@section('content')
<div class="page-header">
    <h1>{{ isset($order) ? 'Edit Order' : 'Create Order' }}</h1>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card" style="max-width:900px;">
    <div class="card-body">
        <form method="POST" action="{{ isset($order) ? route('orders.update', $order) : route('orders.store') }}">
            @csrf
            @isset($order) @method('PUT') @endisset

            <div class="form-row">
                <div class="form-group">
                    <label>Customer Name *</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name ?? '') }}" class="{{ $errors->has('customer_name') ? 'is-invalid' : '' }}">
                    @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="customer_contact" value="{{ old('customer_contact', $order->customer_contact ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Rice Product *</label>
                    <select id="menuSelect" name="menu_id" class="{{ $errors->has('menu_id') ? 'is-invalid' : '' }}">
                        <option value="">Select rice item</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}" data-price="{{ $menu->price_per_kg }}" {{ old('menu_id', $order->menu_id ?? '') == $menu->id ? 'selected' : '' }}>
                                {{ $menu->name }} (PHP {{ number_format($menu->price_per_kg, 2) }}) - Stock: {{ number_format($menu->stock_kg, 2) }}kg
                            </option>
                        @endforeach
                    </select>
                    @error('menu_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Quantity (kg) *</label>
                    <input id="quantityInput" type="number" name="quantity" step="0.01" min="0.01" value="{{ old('quantity', $order->quantity ?? '') }}" class="{{ $errors->has('quantity') ? 'is-invalid' : '' }}">
                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Status *</label>
                    <select name="status">
                        @foreach(['Pending', 'Processing', 'Completed'] as $status)
                            <option value="{{ $status }}" {{ old('status', $order->status ?? 'Pending') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Order Date</label>
                    <input type="date" name="order_date" value="{{ old('order_date', isset($order->order_date) ? $order->order_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>

                <div class="form-group full">
                    <label>Notes</label>
                    <textarea name="notes" rows="3">{{ old('notes', $order->notes ?? '') }}</textarea>
                </div>
            </div>

            <div class="card" style="max-width:350px;margin-bottom:14px;">
                <div class="card-header">Order Calculator</div>
                <div class="card-body">
                    <div><strong>Unit Price:</strong> <span id="unitPrice">PHP 0.00</span></div>
                    <div><strong>Total Cost:</strong> <span id="totalCost">PHP 0.00</span></div>
                    <small style="color:#777;">Total Cost = Quantity x Price per Kilo</small>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($order) ? 'Update Order' : 'Save Order' }}</button>
        </form>
    </div>
</div>

<script>
const menuSelect = document.getElementById('menuSelect');
const quantityInput = document.getElementById('quantityInput');
const unitPriceText = document.getElementById('unitPrice');
const totalCostText = document.getElementById('totalCost');

function updateOrderCalc() {
    const selected = menuSelect.options[menuSelect.selectedIndex];
    const price = parseFloat(selected?.dataset?.price || 0);
    const quantity = parseFloat(quantityInput.value || 0);
    const total = price * quantity;

    unitPriceText.textContent = `PHP ${price.toFixed(2)}`;
    totalCostText.textContent = `PHP ${total.toFixed(2)}`;
}

menuSelect.addEventListener('change', updateOrderCalc);
quantityInput.addEventListener('input', updateOrderCalc);
updateOrderCalc();
</script>
@endsection
<div>
    <!-- An unexamined life is not worth living. - Socrates -->
</div>
