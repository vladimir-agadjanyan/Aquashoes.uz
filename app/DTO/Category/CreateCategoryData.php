<?php

namespace App\DTO\Category;

final readonly class CreateCategoryData {

    public function __construct(
        public string $name,
        public string $locale,
        public ?string $description,
        public bool $isActive,
        public int $sortOrder,
        public ?string $slug = null,
    )
    {
    }
}