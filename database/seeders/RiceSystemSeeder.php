<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RiceSystemSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rice.local'],
            [
                'name' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $menus = collect([
            ['name' => 'Jasmine Rice', 'category' => 'Premium', 'price_per_kg' => 62.00, 'stock_kg' => 180, 'origin' => 'Nueva Ecija', 'description' => 'Fragrant premium rice', 'is_available' => true],
            ['name' => 'Dinorado', 'category' => 'Premium', 'price_per_kg' => 58.00, 'stock_kg' => 145, 'origin' => 'Mindoro', 'description' => 'Aromatic local variety', 'is_available' => true],
            ['name' => 'Sinandomeng', 'category' => 'Regular', 'price_per_kg' => 50.00, 'stock_kg' => 260, 'origin' => 'Isabela', 'description' => 'Popular daily rice', 'is_available' => true],
            ['name' => 'Brown Rice', 'category' => 'Brown', 'price_per_kg' => 68.00, 'stock_kg' => 120, 'origin' => 'Bukidnon', 'description' => 'Healthy whole grain rice', 'is_available' => true],
            ['name' => 'Malagkit Rice', 'category' => 'Glutinous', 'price_per_kg' => 72.00, 'stock_kg' => 95, 'origin' => 'Bicol', 'description' => 'Sticky rice for desserts', 'is_available' => true],
        ])->map(function (array $menuData) {
            return Menu::updateOrCreate(['name' => $menuData['name']], $menuData);
        });

        $orders = [
            ['customer_name' => 'Juan Dela Cruz', 'customer_contact' => '09171234567', 'menu_name' => 'Jasmine Rice', 'quantity' => 8, 'status' => 'Completed', 'notes' => 'Walk-in customer', 'payment' => ['amount_paid' => 496.00, 'payment_method' => 'Cash']],
            ['customer_name' => 'Maria Santos', 'customer_contact' => '09181230000', 'menu_name' => 'Brown Rice', 'quantity' => 5, 'status' => 'Processing', 'notes' => 'Delivery', 'payment' => ['amount_paid' => 200.00, 'payment_method' => 'GCash']],
            ['customer_name' => 'Carlo Reyes', 'customer_contact' => '09225557777', 'menu_name' => 'Sinandomeng', 'quantity' => 10, 'status' => 'Pending', 'notes' => 'Reserved order', 'payment' => ['amount_paid' => 0.00, 'payment_method' => 'Cash']],
        ];

        foreach ($orders as $seedOrder) {
            $menu = $menus->firstWhere('name', $seedOrder['menu_name']);
            if (! $menu) {
                continue;
            }

            $totalCost = (float) $menu->price_per_kg * (float) $seedOrder['quantity'];

            $order = Order::updateOrCreate(
                [
                    'customer_name' => $seedOrder['customer_name'],
                    'menu_id' => $menu->id,
                    'order_date' => now()->toDateString(),
                ],
                [
                    'customer_contact' => $seedOrder['customer_contact'],
                    'quantity' => $seedOrder['quantity'],
                    'unit_price' => $menu->price_per_kg,
                    'total_cost' => $totalCost,
                    'status' => $seedOrder['status'],
                    'notes' => $seedOrder['notes'],
                ]
            );

            $amountPaid = (float) $seedOrder['payment']['amount_paid'];
            $balance = max(0, $totalCost - $amountPaid);
            $changeGiven = max(0, $amountPaid - $totalCost);
            $status = $amountPaid <= 0 ? 'Unpaid' : ($balance > 0 ? 'Partial' : 'Paid');

            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'amount_due' => $totalCost,
                    'amount_paid' => $amountPaid,
                    'balance' => $balance,
                    'change_given' => $changeGiven,
                    'payment_method' => $seedOrder['payment']['payment_method'],
                    'status' => $status,
                    'notes' => 'Seeded demo transaction',
                    'payment_date' => now()->toDateString(),
                ]
            );
        }
    }
}
