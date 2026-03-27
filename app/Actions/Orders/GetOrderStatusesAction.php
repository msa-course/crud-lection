<?php

namespace App\Actions\Orders;

use App\Support\OrderStatus;

class GetOrderStatusesAction
{
    public function execute(): array
    {
        return OrderStatus::values();
    }
}
