<?php

namespace App\Actions\Orders;

use App\Models\Order;
use Illuminate\Support\Collection;

class BuildOrderCreatedOutboxPayloadAction
{
    public function __construct(
        private readonly BuildOrderOutboxPayloadAction $buildOrderOutboxPayloadAction,
    ) {
    }

    public function execute(Order $order, Collection $orderItems, Collection $inventoryAdjustments): array
    {
        return [
            'order' => $this->buildOrderOutboxPayloadAction->execute($order),
            'items' => $orderItems->map(fn ($item): array => [
                'id' => $item->id,
                'sku' => $item->sku,
                'item_name' => $item->item_name,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'line_total' => (float) $item->line_total,
            ])->values()->all(),
            'inventory_adjustments' => $inventoryAdjustments->values()->all(),
        ];
    }
}
