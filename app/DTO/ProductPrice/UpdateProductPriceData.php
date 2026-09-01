<?php

namespace App\DTO\ProductPrice;

final readonly class UpdateProductPriceData
{
    public function __construct(
        public int $id,
        public int $productId,
        public int $minQuantity,
        public ?int $maxQuantity,
        public float $price,
        public ?float $salePrice,
        public bool $isActive,
        public int $sortOrder,
    ) {}
}
