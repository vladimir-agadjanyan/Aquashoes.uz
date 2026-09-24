<?php

namespace App\Repositories;

use App\Models\OrderItem;

class OrderItemRepository
{
    public function __construct(
        private readonly OrderItem $orderItem
    ) {}

    public function create(array $data): OrderItem
    {
        return $this->orderItem->create($data);
    }
}
