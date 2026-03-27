<?php

namespace App\Http\Requests\Api\Example4\Orders;

use App\Support\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_number' => [
                'required',
                'string',
                'max:32',
                Rule::unique('orders', 'order_number')
                    ->where(fn ($query) => $query->where('demo_context', 'example4')),
            ],
            'customer_name' => ['required', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(OrderStatus::values())],
            'comment' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sku' => ['required', 'string', 'max:64'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
