<?php

namespace App\Actions\Orders;

use App\Models\Order;
use Illuminate\Support\Collection;

class CreateOrderItemsAction
{
    public function execute(Order $order, array $items): Collection
    {
        $preparedItems = collect($items)
            ->map(function (array $item): array {
                $quantity = (int) $item['quantity'];
                $unitPrice = (float) $item['unit_price'];

                return [
                    'sku' => (string) $item['sku'],
                    'item_name' => (string) $item['item_name'],
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => round($quantity * $unitPrice, 2),
                ];
            })
            ->values()
            ->all();

        return $order->items()->createMany($preparedItems);
    }
}
