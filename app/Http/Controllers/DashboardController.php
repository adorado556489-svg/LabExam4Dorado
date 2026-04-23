<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'menuCount' => Menu::count(),
            'lowStockCount' => Menu::where('stock_kg', '<=', 10)->count(),
            'orderCount' => Order::count(),
            'pendingOrders' => Order::where('status', 'Pending')->count(),
            'processingOrders' => Order::where('status', 'Processing')->count(),
            'completedOrders' => Order::where('status', 'Completed')->count(),
            'totalSales' => Payment::sum('amount_paid'),
            'totalBalance' => Payment::sum('balance'),
        ]);
    }
}
