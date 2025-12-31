<?php

namespace App\Services;

use Exception;
use App\Models\Ecommerce\Order;

class OrderService
{
    public function calculateTotal(array $items): float
    {
        return collect($items)->sum(fn ($item) =>
            $item['quantity'] * $item['price']
        );
    }

    public function validateStatusTransition(Order $order, string $newStatus): void
    {
        if ($order->order_status === 'completed') {
            throw new Exception('Completed orders cannot be modified');
        }

        if ($newStatus === 'cancelled' && $order->order_status !== 'pending') {
            throw new Exception('Only pending orders can be cancelled');
        }
    }
}
