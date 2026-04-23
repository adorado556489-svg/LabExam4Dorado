<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with(['order.menu'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->whereHas('order', function ($orderQuery) use ($search) {
                    $orderQuery->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('id', $search);
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->string('date_from')->toString()))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->string('date_to')->toString()))
            ->latest()
            ->paginate(10);

        return view('payments.index', [
            'payments' => $payments,
            'totalPaid' => Payment::sum('amount_paid'),
            'totalBalance' => Payment::sum('balance'),
            'totalTransactions' => Payment::count(),
        ]);
    }

    public function create(Request $request): View
    {
        $orders = Order::with('menu')
            ->whereDoesntHave('payment')
            ->latest()
            ->get();

        return view('payments.form', compact('orders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePayment($request);
        $order = Order::findOrFail((int) $data['order_id']);

        if ($order->payment()->exists()) {
            return back()->withErrors(['order_id' => 'A payment already exists for this order.'])->withInput();
        }

        $calculated = $this->calculateAmounts((float) $order->total_cost, (float) $data['amount_paid']);

        $payment = Payment::create([
            ...$data,
            'amount_due' => (float) $order->total_cost,
            'status' => $calculated['status'],
            'balance' => $calculated['balance'],
            'change_given' => $calculated['change'],
        ]);

        return redirect()->route('payments.show', $payment)->with('success', 'Payment processed successfully.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['order.menu']);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        $orders = Order::with('menu')->where('id', $payment->order_id)->get();

        return view('payments.form', compact('payment', 'orders'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $data = $this->validatePayment($request, $payment);
        $amountDue = (float) $payment->order->total_cost;
        $calculated = $this->calculateAmounts($amountDue, (float) $data['amount_paid']);

        $payment->update([
            ...$data,
            'amount_due' => $amountDue,
            'status' => $calculated['status'],
            'balance' => $calculated['balance'],
            'change_given' => $calculated['change'],
        ]);

        return redirect()->route('payments.show', $payment)->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment record deleted successfully.');
    }

    private function validatePayment(Request $request, ?Payment $payment = null): array
    {
        return $request->validate([
            'order_id' => [
                'required',
                'exists:orders,id',
                Rule::unique('payments', 'order_id')->ignore($payment?->id),
            ],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'payment_date' => ['nullable', 'date'],
        ]);
    }

    private function calculateAmounts(float $amountDue, float $amountPaid): array
    {
        $balance = max(0, $amountDue - $amountPaid);
        $change = max(0, $amountPaid - $amountDue);
        $status = $amountPaid <= 0 ? 'Unpaid' : ($balance > 0 ? 'Partial' : 'Paid');

        return [
            'balance' => $balance,
            'change' => $change,
            'status' => $status,
        ];
    }
}
