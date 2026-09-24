<?php

namespace App\DTO\Order;

final readonly class CreateOrderItemData
{
    public function __construct(
        public int $productId,
        public int $productVariantId,
        public string $productName,
        public ?string $colorName,
        public ?string $sizeName,
        public ?string $sku,
        public int $quantity,
        public float $price,
        public float $total,
    ) {}
}
