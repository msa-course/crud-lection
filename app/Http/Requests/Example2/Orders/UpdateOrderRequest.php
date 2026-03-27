<?php

namespace App\Http\Requests\Example2\Orders;

use App\Models\Order;

class UpdateOrderRequest extends OrderPayloadRequest
{
    public function rules(): array
    {
        $order = $this->route('order');

        return $this->payloadRules($order instanceof Order ? $order : null);
    }
}
