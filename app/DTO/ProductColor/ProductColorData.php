<?php

namespace App\DTO\ProductColor;

final readonly class ProductColorData
{
    public function __construct(
        public int $id,
        public string $slug,
        public bool $isActive,
        public int $sortOrder,
    ) {}
}
