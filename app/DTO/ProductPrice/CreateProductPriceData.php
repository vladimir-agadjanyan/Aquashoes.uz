<?php

namespace App\DTO\ProductPrice;

final readonly class CreateProductPriceData
{
    public function __construct(
        public int $productId,
        public int $minQuantity,
        public ?int $maxQuantity,
        public float $price,
        public ?float $salePrice,
        public bool $isActive,
        public int $sortOrder,
    ) {}
}
