<?php

namespace App\Http\Requests\Example2\Orders;

use App\Models\Order;
use App\Support\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class OrderPayloadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function payloadRules(?Order $order = null): array
    {
        return [
            'order_number' => [
                'required',
                'string',
                'max:32',
                Rule::unique('orders', 'order_number')
                    ->where(fn ($query) => $query->where('demo_context', $this->demoContext()))
                    ->ignore($order?->id),
            ],
            'customer_name' => ['required', 'string', 'max:255'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(OrderStatus::values())],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function demoContext(): string
    {
        return 'example2';
    }
}
