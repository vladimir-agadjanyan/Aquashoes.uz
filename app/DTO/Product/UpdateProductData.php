<?php

namespace App\DTO\Product;

final readonly class UpdateProductData
{
    /**
     * @param  ProductTranslationData[]  $translations
     * @param  ProductVariantData[]  $variants
     */
    public function __construct(
        public int $id,
        public int $categoryId,
        public array $translations,
        public array $variants,
        public bool $isActive,
        public int $sortOrder,
        public string $slug,
    ) {}
}
