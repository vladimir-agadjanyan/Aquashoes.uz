<?php

namespace App\DTO\ProductSize;

final readonly class UpdateProductSizeData
{
    public function __construct(
        public int $id,
        public string $name,
        public bool $isActive,
        public int $sortOrder,
    ) {}
}
