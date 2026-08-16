<?php

namespace App\DTO\Product;

final readonly class ProductMediaData
{
    public function __construct(
        public string $type,
        public string $path,
        public int $sortOrder,
        public bool $isMain,
    ) {}
}
