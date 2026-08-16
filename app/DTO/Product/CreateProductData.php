<?php

namespace App\DTO\Product;

final readonly class CreateProductData
{
    /**
     * @param  ProductTranslationData[]  $translations
     * @param  ProductVariantData[]  $variants
     */
    public function __construct(
        public int $categoryId,
        public array $translations,
        public array $variants,
        public bool $isActive,
        public int $sortOrder,
        public string $slug,
    ) {}
}
