<?php

namespace App\Http\Requests\Api\Example3\Orders;

class UpdateOrderRequest extends OrderPayloadRequest
{
    public function rules(): array
    {
        $id = $this->route('id');

        return $this->payloadRules(is_numeric($id) ? (int) $id : null);
    }
}
