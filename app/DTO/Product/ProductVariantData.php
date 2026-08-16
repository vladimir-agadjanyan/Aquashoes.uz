<?php

namespace App\DTO\Product;

final readonly class ProductVariantData
{
    public function __construct(
        public ?int $id,
        public int $productColorId,
        public int $productSizeId,
        public string $sku,
        public int $stock,
        public bool $isActive,
        public int $sortOrder,
    ) {}
}
