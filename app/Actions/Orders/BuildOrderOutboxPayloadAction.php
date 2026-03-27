<?php

namespace App\Actions\Orders;

use App\Models\Order;

class BuildOrderOutboxPayloadAction
{
    public function execute(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'item_name' => $order->item_name,
            'quantity' => $order->quantity,
            'unit_price' => (float) $order->unit_price,
            'status' => $order->status,
            'comment' => $order->comment,
            'total_amount' => round((float) $order->unit_price * $order->quantity, 2),
            'created_at' => optional($order->created_at)->toISOString(),
            'updated_at' => optional($order->updated_at)->toISOString(),
        ];
    }
}
