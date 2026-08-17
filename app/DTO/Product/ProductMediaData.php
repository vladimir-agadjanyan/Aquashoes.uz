<?php

namespace App\DTO\Product;

final readonly class ProductMediaData
{
    public function __construct(
        public ?int $id,
        public ?int $productId,
        public string $type,
        public string $path,
        public int $sortOrder,
        public bool $isMain,
    ) {}
}
