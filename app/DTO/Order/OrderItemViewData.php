<?php

namespace App\DTO\Order;

final readonly class OrderItemViewData
{
    public function __construct(
        public string $productName,
        public ?string $image,
        public ?string $colorName,
        public ?string $sizeName,
        public ?string $sku,
        public int $quantity,
        public float $price,
        public float $total,
    ) {}
}
