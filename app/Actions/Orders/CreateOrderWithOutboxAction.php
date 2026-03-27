<?php

namespace App\Actions\Orders;

use App\Actions\Outbox\CreateOutboxMessageAction;
use App\Models\Order;
use App\Support\OrderStatus;
use Illuminate\Support\Facades\DB;

class CreateOrderWithOutboxAction
{
    private const DEMO_CONTEXT = 'example4';

    public function __construct(
        private readonly CreateOrderAction $createOrderAction,
        private readonly CreateOrderItemsAction $createOrderItemsAction,
        private readonly DecreaseInventoryStocksAction $decreaseInventoryStocksAction,
        private readonly BuildOrderCreatedOutboxPayloadAction $buildOrderCreatedOutboxPayloadAction,
        private readonly CreateOutboxMessageAction $createOutboxMessageAction,
    ) {
    }

    public function execute(array $payload): Order
    {
        return DB::transaction(function () use ($payload): Order {
            $items = $payload['items'];
            $orderPayload = $this->buildOrderPayload($payload, $items);

            // Step 1: Create order.
            $order = $this->createOrderAction->execute($orderPayload);

            // Step 2: Create order items.
            $orderItems = $this->createOrderItemsAction->execute($order, $items);

            // Step 3: Decrease inventory stock.
            $inventoryAdjustments = $this->decreaseInventoryStocksAction->execute($items);

            // Step 4: Write integration event into outbox log.
            $eventPayload = $this->buildOrderCreatedOutboxPayloadAction->execute($order, $orderItems, $inventoryAdjustments);

            $this->createOutboxMessageAction->execute(
                aggregateType: 'order',
                aggregateId: $order->id,
                eventType: 'order.created',
                payload: $eventPayload,
            );

            return $order;
        });
    }

    protected function buildOrderPayload(array $payload, array $items): array
    {
        $totalQuantity = collect($items)->sum(fn (array $item): int => (int) $item['quantity']);
        $totalAmount = collect($items)->sum(
            fn (array $item): float => ((int) $item['quantity']) * (float) $item['unit_price']
        );

        return [
            'order_number' => $payload['order_number'],
            'customer_name' => $payload['customer_name'],
            'item_name' => count($items) === 1 ? (string) $items[0]['item_name'] : 'multiple-items',
            'quantity' => $totalQuantity,
            'unit_price' => $totalQuantity > 0 ? round($totalAmount / $totalQuantity, 2) : 0,
            'status' => $payload['status'] ?? OrderStatus::New->value,
            'comment' => $payload['comment'] ?? null,
            'demo_context' => self::DEMO_CONTEXT,
        ];
    }
}
