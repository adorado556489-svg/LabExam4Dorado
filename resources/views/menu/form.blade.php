@extends('layouts.app')

@section('title', isset($menu) ? 'Edit Rice Product' : 'Add Rice Product')

@section('content')
<div class="page-header">
    <h1>{{ isset($menu) ? 'Edit Rice Product' : 'Add Rice Product' }}</h1>
    <a href="{{ route('menu.index') }}" class="btn btn-secondary">← Back</a>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-header">{{ isset($menu) ? 'Update Product Details' : 'New Rice Product' }}</div>
    <div class="card-body">
        <form method="POST" action="{{ isset($menu) ? route('menu.update', $menu) : route('menu.store') }}">
            @csrf
            @isset($menu) @method('PUT') @endisset

            <div class="form-row">
                <div class="form-group full">
                    <label>Product Name *</label>
                    <input type="text" name="name"
                        class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                        value="{{ old('name', $menu->name ?? '') }}"
                        placeholder="e.g. Jasmine Rice, Dinorado, Sinandomeng">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" class="{{ $errors->has('category') ? 'is-invalid' : '' }}">
                        <option value="">Select Category</option>
                        @foreach(['Premium', 'Regular', 'Special', 'Organic', 'Brown', 'Glutinous', 'Other'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $menu->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>Price per Kilo (₱) *</label>
                    <input type="number" name="price_per_kg" step="0.01" min="0"
                        class="{{ $errors->has('price_per_kg') ? 'is-invalid' : '' }}"
                        value="{{ old('price_per_kg', $menu->price_per_kg ?? '') }}"
                        placeholder="0.00">
                    @error('price_per_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>Stock (kg) *</label>
                    <input type="number" name="stock_kg" step="0.01" min="0"
                        class="{{ $errors->has('stock_kg') ? 'is-invalid' : '' }}"
                        value="{{ old('stock_kg', $menu->stock_kg ?? '') }}"
                        placeholder="0">
                    @error('stock_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label>Origin / Supplier</label>
                    <input type="text" name="origin"
                        value="{{ old('origin', $menu->origin ?? '') }}"
                        placeholder="e.g. Nueva Ecija, Mindanao">
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="is_available">
                        <option value="1" {{ old('is_available', $menu->is_available ?? 1) == 1 ? 'selected' : '' }}>Available</option>
                        <option value="0" {{ old('is_available', $menu->is_available ?? 1) == 0 ? 'selected' : '' }}>Unavailable</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" rows="3"
                        placeholder="Product notes, grain type, cooking quality, etc...">{{ old('description', $menu->description ?? '') }}</textarea>
                </div>
            </div>

            <hr class="divider">
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">
                    {{ isset($menu) ? 'Update Product' : 'Save Product' }}
                </button>
                <a href="{{ route('menu.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
