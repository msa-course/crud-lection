<?php

namespace App\Actions\Orders;

use App\Models\Order;

class UpdateOrderAction
{
    public function __construct(private readonly FindOrderByIdAction $findOrderByIdAction)
    {
    }

    public function execute(int $id, array $payload, ?string $demoContext = null): Order
    {
        $order = $this->findOrderByIdAction->execute($id, $demoContext);

        $order->fill($payload);
        $order->save();

        return $order->refresh();
    }
}
