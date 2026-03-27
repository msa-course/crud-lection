<?php

namespace App\Http\Requests\Api\Example3\Orders;

class StoreOrderRequest extends OrderPayloadRequest
{
    public function rules(): array
    {
        return $this->payloadRules();
    }
}
