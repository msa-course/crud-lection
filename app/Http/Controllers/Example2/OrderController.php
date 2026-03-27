<?php

namespace App\Http\Controllers\Example2;

use App\Actions\Orders\CreateOrderAction;
use App\Actions\Orders\DeleteOrderAction;
use App\Actions\Orders\GetOrderStatusesAction;
use App\Actions\Orders\ListOrdersAction;
use App\Actions\Orders\UpdateOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Example2\Orders\IndexOrderRequest;
use App\Http\Requests\Example2\Orders\StoreOrderRequest;
use App\Http\Requests\Example2\Orders\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;

class OrderController extends Controller
{
    private const DEMO_CONTEXT = 'example2';

    public function __construct(
        private readonly ListOrdersAction $listOrdersAction,
        private readonly CreateOrderAction $createOrderAction,
        private readonly UpdateOrderAction $updateOrderAction,
        private readonly DeleteOrderAction $deleteOrderAction,
        private readonly GetOrderStatusesAction $getOrderStatusesAction,
    ) {
    }

    public function index(IndexOrderRequest $request)
    {
        $orders = $this->listOrdersAction->execute($request->status(),$request, 10, self::DEMO_CONTEXT);

        return view('example2.orders.index', [
            'orders' => $orders,
            'activeStatus' => $request->status(),
            'statuses' => $this->getOrderStatusesAction->execute(),
        ]);
    }

    public function create()
    {
        return view('example2.orders.create', [
            'statuses' => $this->getOrderStatusesAction->execute(),
        ]);
    }

    public function store(StoreOrderRequest $request)
    {
        $payload = $request->validated();
        $payload['demo_context'] = self::DEMO_CONTEXT;

        $order = $this->createOrderAction->execute($payload);

        return redirect()
            ->route('example2.orders.index')
            ->with('success', "Заказ {$order->order_number} успешно создан.");
    }

    public function edit(Order $order)
    {
        $this->ensureContext($order);

        return view('example2.orders.edit', [
            'order' => OrderResource::make($order)->resolve(request()),
            'statuses' => $this->getOrderStatusesAction->execute(),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $this->ensureContext($order);

        $updatedOrder = $this->updateOrderAction->execute($order->id, $request->validated(), self::DEMO_CONTEXT);

        return redirect()
            ->route('example2.orders.index')
            ->with('success', "Заказ {$updatedOrder->order_number} успешно обновлен.");
    }

    public function destroy(Order $order)
    {
        $this->ensureContext($order);
        $this->deleteOrderAction->execute($order->id, self::DEMO_CONTEXT);

        return redirect()
            ->route('example2.orders.index')
            ->with('success', 'Заказ удален.');
    }

    private function ensureContext(Order $order): void
    {
        abort_if($order->demo_context !== self::DEMO_CONTEXT, 404);
    }
}
