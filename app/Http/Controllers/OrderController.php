<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with(['menu', 'payment'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where('customer_name', 'like', "%{$search}%")
                    ->orWhereHas('menu', fn ($menuQuery) => $menuQuery->where('name', 'like', "%{$search}%"));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $menus = Menu::where('is_available', true)->where('stock_kg', '>', 0)->orderBy('name')->get();

        return view('orders.form', compact('menus'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateOrder($request);
        $menu = Menu::findOrFail((int) $data['menu_id']);

        if ($menu->stock_kg < $data['quantity']) {
            return back()->withErrors(['quantity' => 'Insufficient stock for this order.'])->withInput();
        }

        $unitPrice = (float) $menu->price_per_kg;
        $quantity = (float) $data['quantity'];
        $total = $quantity * $unitPrice;

        $order = Order::create([
            ...$data,
            'unit_price' => $unitPrice,
            'total_cost' => $total,
        ]);

        $menu->decrement('stock_kg', $quantity);

        return redirect()->route('orders.show', $order)->with('success', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        $order->load(['menu', 'payment']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        $menus = Menu::orderBy('name')->get();

        return view('orders.form', compact('order', 'menus'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $this->validateOrder($request);
        $menu = Menu::findOrFail((int) $data['menu_id']);
        $oldQuantity = (float) $order->quantity;
        $newQuantity = (float) $data['quantity'];

        if ($order->menu_id !== $menu->id) {
            $order->menu->increment('stock_kg', $oldQuantity);
            if ($menu->stock_kg < $newQuantity) {
                return back()->withErrors(['quantity' => 'Insufficient stock for this order.'])->withInput();
            }
            $menu->decrement('stock_kg', $newQuantity);
        } else {
            $difference = $newQuantity - $oldQuantity;
            if ($difference > 0 && $menu->stock_kg < $difference) {
                return back()->withErrors(['quantity' => 'Insufficient stock for this order.'])->withInput();
            }
            $menu->decrement('stock_kg', $difference);
        }

        $unitPrice = (float) $menu->price_per_kg;
        $total = $newQuantity * $unitPrice;

        $order->update([
            ...$data,
            'unit_price' => $unitPrice,
            'total_cost' => $total,
        ]);

        if ($order->payment) {
            $amountPaid = (float) $order->payment->amount_paid;
            $balance = max(0, $total - $amountPaid);
            $change = max(0, $amountPaid - $total);
            $status = $amountPaid <= 0 ? 'Unpaid' : ($balance > 0 ? 'Partial' : 'Paid');
            $order->payment->update([
                'amount_due' => $total,
                'balance' => $balance,
                'change_given' => $change,
                'status' => $status,
            ]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->menu->increment('stock_kg', (float) $order->quantity);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }

    private function validateOrder(Request $request): array
    {
        return $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_contact' => ['nullable', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'status' => ['required', 'in:Pending,Processing,Completed'],
            'notes' => ['nullable', 'string'],
            'order_date' => ['nullable', 'date'],
        ]);
    }
}
