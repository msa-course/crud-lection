<?php

namespace App\Http\Requests\Example2\Orders;

class StoreOrderRequest extends OrderPayloadRequest
{
    public function rules(): array
    {
        return $this->payloadRules();
    }
}
