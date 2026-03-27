<?php

namespace App\Http\Requests\Api\Example4\Orders;

use App\Http\Requests\Api\Example3\Orders\UpdateOrderRequest as BaseUpdateOrderRequest;

class UpdateOrderRequest extends BaseUpdateOrderRequest
{
    protected function demoContext(): string
    {
        return 'example4';
    }
}
