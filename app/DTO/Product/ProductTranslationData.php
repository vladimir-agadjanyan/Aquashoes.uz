<?php

namespace App\DTO\Product;

final readonly class ProductTranslationData
{
    public function __construct(
        public string $locale,
        public string $name,
        public ?string $shortDescription,
        public ?string $description,
        public ?string $characteristics,
    ) {}
}
