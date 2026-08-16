<?php

namespace App\DTO\Product;

final readonly class ProductPriceData
{
    public function __construct(
        public int $minQuantity,
        public ?int $maxQuantity,
        public float $price,
        public ?float $salePrice,
        public bool $isActive,
        public int $sortOrder,
    ) {}
}
