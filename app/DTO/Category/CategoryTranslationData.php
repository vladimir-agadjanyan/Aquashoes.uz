<?php

namespace App\DTO\Category;

final readonly class CategoryTranslationData
{
    public function __construct(
        public string $locale,
        public string $name,
        public ?string $description,
    ) {}
}
