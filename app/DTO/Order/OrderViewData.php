<?php

namespace App\DTO\Order;

use App\Models\Order;
use Illuminate\Support\Collection;

final readonly class OrderViewData
{
    public function __construct(
        public Order $order,
        public Collection $items,
    ) {}
}
