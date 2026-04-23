<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $menus = Menu::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('menu.index', compact('menus'));
    }

    public function create(): View
    {
        return view('menu.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:menus,name'],
            'category' => ['required', 'string', 'max:100'],
            'price_per_kg' => ['required', 'numeric', 'min:0'],
            'stock_kg' => ['required', 'numeric', 'min:0'],
            'origin' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $data['is_available'] = $request->boolean('is_available');
        Menu::create($data);

        return redirect()->route('menu.index')->with('success', 'Rice product added successfully.');
    }

    public function show(Menu $menu): View
    {
        return view('menu.show', compact('menu'));
    }

    public function edit(Menu $menu): View
    {
        return view('menu.form', compact('menu'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:menus,name,'.$menu->id],
            'category' => ['required', 'string', 'max:100'],
            'price_per_kg' => ['required', 'numeric', 'min:0'],
            'stock_kg' => ['required', 'numeric', 'min:0'],
            'origin' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $data['is_available'] = $request->boolean('is_available');
        $menu->update($data);

        return redirect()->route('menu.index')->with('success', 'Rice product updated successfully.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->orders()->exists()) {
            return redirect()->route('menu.index')->with('warning', 'Cannot delete a menu item that already has orders.');
        }

        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Rice product deleted successfully.');
    }
}
