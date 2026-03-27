<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private const DEMO_CONTEXT = 'example1';
    private const STATUSES = ['new', 'processing', 'completed', 'cancelled'];

    public function index()
    {
        return view('example1.orders.index', [
            'orders' => Order::query()
                ->where('demo_context', self::DEMO_CONTEXT)
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return view('example1.orders.create', [
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $payload = $this->validateOrder($request);
        $payload['demo_context'] = self::DEMO_CONTEXT;

        Order::create($payload);

        return redirect()
            ->route('example1.orders.index')
            ->with('success', 'Заказ успешно создан.');
    }

    public function edit(Order $order)
    {
        $this->ensureContext($order);

        return view('example1.orders.edit', [
            'order' => $order,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $this->ensureContext($order);
        $order->update($this->validateOrder($request, $order));

        return redirect()
            ->route('example1.orders.index')
            ->with('success', 'Заказ успешно обновлен.');
    }

    public function destroy(Order $order)
    {
        $this->ensureContext($order);
        $order->delete();

        return redirect()
            ->route('example1.orders.index')
            ->with('success', 'Заказ удален.');
    }

    protected function validateOrder(Request $request, ?Order $order = null): array
    {
        return $request->validate([
            'order_number' => [
                'required',
                'string',
                'max:32',
                Rule::unique('orders', 'order_number')
                    ->where(fn ($query) => $query->where('demo_context', self::DEMO_CONTEXT))
                    ->ignore($order?->id),
            ],
            'customer_name' => ['required', 'string', 'max:255'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function ensureContext(Order $order): void
    {
        abort_if($order->demo_context !== self::DEMO_CONTEXT, 404);
    }
}
