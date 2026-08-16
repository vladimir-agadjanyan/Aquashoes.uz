<?php

namespace App\DTO\Product;

final readonly class ProductData
{
    public function __construct(
        public int $id,
        public string $slug,
        public bool $isActive,
        public int $sortOrder,
    ) {}
}
