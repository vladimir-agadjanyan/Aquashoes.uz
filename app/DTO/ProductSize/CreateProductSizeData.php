<?php

namespace App\DTO\ProductSize;

final readonly class CreateProductSizeData
{
    public function __construct(
        public string $name,
        public bool $isActive,
        public int $sortOrder,
    ) {}
}
