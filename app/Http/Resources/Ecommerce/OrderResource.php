<?php

namespace App\Http\Resources\Ecommerce;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'customer_name' => $this->customer_name,
            'order_items'   => $this->order_items,
            'status'        => $this->order_status ?? 'Pending',
            'total_amount'  => $this->total_amount,
            'created_at'    => $this->created_at->toDateTimeString()
        ];
    }
}

