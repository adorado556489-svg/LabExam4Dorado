@extends('layouts.app')

@section('title', 'Rice Menu')

@section('content')
<div class="page-header">
    <h1>Rice Menu</h1>
    <a href="{{ route('menu.create') }}" class="btn btn-primary">+ Add Rice Product</a>
</div>

<div class="card">
    <div class="card-body" style="padding-bottom:0;">
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search by name or category..." value="{{ request('search') }}" style="max-width:280px;">
            <button type="submit" class="btn btn-secondary">Search</button>
            @if(request('search'))
                <a href="{{ route('menu.index') }}" class="btn btn-secondary">Clear</a>
            @endif
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price / kg</th>
                <th>Stock (kg)</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
            <tr>
                <td style="color:#aaa;">{{ $menu->id }}</td>
                <td><strong>{{ $menu->name }}</strong>
                    @if($menu->description)
                        <div style="font-size:11px;color:#999;">{{ Str::limit($menu->description, 50) }}</div>
                    @endif
                </td>
                <td>{{ $menu->category }}</td>
                <td class="price">₱{{ number_format($menu->price_per_kg, 2) }}</td>
                <td>
                    {{ $menu->stock_kg }}
                    @if($menu->stock_kg <= 10)
                        <span class="badge badge-danger">Low</span>
                    @endif
                </td>
                <td>
                    @if($menu->is_available)
                        <span class="badge badge-success">Available</span>
                    @else
                        <span class="badge badge-secondary">Unavailable</span>
                    @endif
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('menu.show', $menu) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('menu.edit', $menu) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route('menu.destroy', $menu) }}" onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding:30px;color:#aaa;">
                    No rice products found. <a href="{{ route('menu.create') }}" style="color:#2e7d32;">Add one →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($menus->hasPages())
    <div class="card-body">
        {{ $menus->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
