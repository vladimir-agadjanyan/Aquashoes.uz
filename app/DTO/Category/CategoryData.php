<?php

namespace App\DTO\Category;

final readonly class CategoryData
{
    public function __construct(
        public int $id,
        public string $slug,
        public bool $isActive,
        public int $sortOrder,
    )
    {
    }
}