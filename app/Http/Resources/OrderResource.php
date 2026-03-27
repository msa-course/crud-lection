<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $unitPrice = (float) $this->unit_price;

        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'customer_name' => $this->customer_name,
            'item_name' => $this->item_name,
            'quantity' => $this->quantity,
            'unit_price' => $unitPrice,
            'status' => $this->status,
            'comment' => $this->comment,
            'total_amount' => round($unitPrice * $this->quantity, 2),
        ];
    }
}
