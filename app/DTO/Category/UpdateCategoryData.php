<?php

namespace App\DTO\Category;

final readonly class UpdateCategoryData
{
    public function __construct(
        public int $id,
        public string $name,
        public string $locale,
        public ?string $description,
        public bool $isActive,
        public int $sortOrder,
        public ?string $slug = null,
    ) {
    }
}